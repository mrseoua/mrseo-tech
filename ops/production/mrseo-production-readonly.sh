#!/usr/bin/env bash
# Read-only production inventory. Optional second argument: approved combined access log.
# Outputs types, versions, flags, permission bits and aggregate counts only.
set +x
set -u
export LC_ALL=C
umask 077

root=${1:-}
log=${2:-}
section() { printf '\n[%s]\n' "$1"; }
unknown() { printf '%s=not_verified\n' "$1"; }
have() { command -v "$1" >/dev/null 2>&1; }
if [[ -z $root ]] || ! cd -- "$root" 2>/dev/null || [[ ! -f wp-includes/version.php ]]; then
  printf 'error=wordpress_root_required\n'
  exit 2
fi

section topology
if have ps; then
  ps -eo comm= 2>/dev/null | awk '
    /^(nginx|apache2|httpd|caddy|lshttpd|openlitespeed|php-fpm([0-9.]*)?|mysqld|mariadbd|redis-server|varnishd)$/ { n[$1]++ }
    END { for(p in n) printf "visible_process.%s=%d\n",p,n[p] }' | sort
else
  unknown visible_processes
fi
if have ss; then
  ss -Hlt 2>/dev/null | awk '
    { port=$4; sub(/^.*:/,"",port); if (port ~ /^(80|443|8080|9000|3306|6379)$/) n[port]++ }
    END { for(p in n) printf "visible_tcp_port.%s=%d\n",p,n[p] }' | sort
else
  unknown visible_tcp_ports
fi
if have nginx; then
  nginx -v 2>&1 | awk '/^nginx version: nginx\/[0-9.]+$/ {print "nginx_binary=" $NF}'
fi
for server in apache2 httpd; do
  if have "$server"; then
    "$server" -v 2>/dev/null | awk '/^Server version: Apache\/[0-9.]+/ {print "apache_binary=" $3; exit}'
    break
  fi
done
if have apachectl; then
  apachectl -M 2>/dev/null | awk '$1 ~ /^(headers|cache|cache_disk|deflate|brotli|proxy|proxy_fcgi|security2|security3|mpm_event|mpm_prefork|mpm_worker)_module$/ {print "apache_module=" $1}'
fi

section php
if have php; then
  php -d display_errors=0 -d log_errors=0 -r '
    printf("php_cli_version=%s\nphp_sapi=%s\n",PHP_VERSION,PHP_SAPI);
    foreach (["mbstring","mysqli","openssl","Zend OPcache"] as $name) printf("extension_%s=%s\n",strtolower(str_replace(" ","_",$name)),extension_loaded($name)?"on":"off");
    foreach (["memory_limit","max_execution_time","max_input_time","post_max_size","opcache.enable","opcache.enable_cli","opcache.validate_timestamps","opcache.revalidate_freq","opcache.memory_consumption"] as $name) {
        $v=ini_get($name);
        if ($v!==false && preg_match("/^(?:-?[0-9]+[kmg]?|)$/i",$v)) printf("cli.%s=%s\n",$name,$v === "" ? "unset" : $v);
    }
    $op=function_exists("opcache_get_status")?opcache_get_status(false):false;
    foreach (["hits","misses","num_cached_scripts","oom_restarts"] as $name) {
        $v=$op["opcache_statistics"][$name]??null;
        if (is_int($v)) printf("cli.opcache.%s=%d\n",$name,$v);
    }' 2>/dev/null
else
  unknown php_cli
fi
for fpm in php-fpm php-fpm8.5 php-fpm8.4 php-fpm8.3 php-fpm8.2; do
  if have "$fpm"; then
    "$fpm" -v 2>/dev/null | awk '/^PHP [0-9.]+/ {print "fpm_binary=" $2; exit}'
    if have timeout; then
      # Filter phpinfo internally. Pool overrides and live counters are separate.
      timeout 5 "$fpm" -i 2>/dev/null | awk -F ' => ' '
        $1 ~ /^(opcache.enable|opcache.validate_timestamps|opcache.revalidate_freq|opcache.memory_consumption)$/ &&
        $2 ~ /^(On|Off|[0-9]+)$/ {print "fpm_binary_config." $1 "=" $2}'
    fi
    break
  fi
done
unknown fpm_live_opcache_and_pool
unknown edge_waf_and_shared_cache_rules

section permissions
permissions() {
  local label=$1 file=$2 mode writebit
  if [[ ! -e $file ]]; then printf '%s=missing_or_hidden\n' "$label"; return; fi
  mode=$(stat -Lc '%a' -- "$file" 2>/dev/null) || mode=unavailable
  if [[ ! $mode =~ ^[0-7]{3,4}$ ]]; then mode=unavailable; fi
  if [[ -w $file ]]; then writebit=yes; else writebit=no; fi
  printf '%s_mode=%s %s_writable_by_ssh_user=%s\n' "$label" "$mode" "$label" "$writebit"
}
permissions webroot .
permissions wp_includes wp-includes
permissions wp_config_local wp-config.php
if [[ ! -f wp-config.php ]]; then permissions wp_config_parent ../wp-config.php; fi
permissions wp_content wp-content
permissions plugins wp-content/plugins
permissions themes wp-content/themes
permissions uploads wp-content/uploads
for dropin in db.php object-cache.php advanced-cache.php; do
  if [[ -f "wp-content/$dropin" ]]; then printf 'dropin.%s=present\n' "$dropin"; fi
done

section aggregate_limits
if [[ -r /proc/loadavg ]]; then
  awk '{if ($1 ~ /^[0-9.]+$/ && $2 ~ /^[0-9.]+$/ && $3 ~ /^[0-9.]+$/) printf "visible_load_1_5_15=%s,%s,%s\n",$1,$2,$3}' /proc/loadavg
fi
# The optional file is explicitly selected by the operator and must use the
# standard combined log format. Read at most its last 10,000 lines.
if [[ -n $log && -f $log && -r $log ]]; then
  tail -n 10000 -- "$log" 2>/dev/null | awk '
    match($0, /" (200|[1-5][0-9][0-9]) /) {
      code=substr($0,RSTART+2,3); samples++;
      if(code=="429") throttled++;
      if(code ~ /^5/) errors++;
    }
    END {printf "access_log_parsed=%d http_429=%d http_5xx=%d\n",samples,throttled,errors}'
else
  unknown access_log_aggregates
fi

section wordpress
if have php; then
  php -d display_errors=0 -d log_errors=0 -r '
    $contents=file_get_contents("wp-includes/version.php",false,null,0,8192);
    $pattern="~".preg_quote(chr(36)."wp_version","~")."\\s*=\\s*[\\x27\\x22]([0-9][0-9A-Za-z.+-]{0,31})[\\x27\\x22]~";
    if (is_string($contents) && preg_match($pattern,$contents,$result)) printf("wp_core=%s\n",$result[1]);' 2>/dev/null
fi
if ! have wp; then
  unknown wp_cli_database_and_cron
  printf "scope=ssh_visible_cli_only\n"
  exit 0
fi

# "wp config get" parses a single literal. Never dump the complete config.
wp_safe() { wp --path="$PWD" --no-color "$@" 2>/dev/null; }
prefix=$(wp_safe config get table_prefix --type=variable) || prefix=''
if [[ ! $prefix =~ ^[a-zA-Z0-9_]{1,40}$ ]]; then
  unknown wp_table_prefix
  exit 0
fi
for setting in WP_CACHE DISABLE_WP_CRON ALTERNATE_WP_CRON; do
  value=$(wp_safe config get "$setting" --type=constant) || value=unset_or_dynamic
  case "$value" in
    1|true|TRUE) value=on ;;
    0|false|FALSE|'') value=off ;;
    *) value=unset_or_dynamic ;;
  esac
  printf '%s=%s\n' "$setting" "$value"
done
# wp db query uses the configured credentials internally and does not bootstrap
# WordPress plugins or the theme. Suppress native client errors with connection data.
db() { wp_safe db query "$1" --skip-column-names --batch; }

if have php; then
  # Pass encoded options via stdin only. PHP emits validated plugin headers or
  # two specific cron hook names. Other options and hook arguments stay private.
  db "SELECT option_name,HEX(option_value) FROM ${prefix}options WHERE option_name IN ('active_plugins','cron')" |
    php -d display_errors=0 -d log_errors=0 -r '
      $active=null; $cron=null;
      while (($row=fgets(STDIN))!==false) {
        $parts=explode("\t",trim($row),2);
        if (count($parts)!==2 || !ctype_xdigit($parts[1]) || strlen($parts[1]) % 2) continue;
        $raw=hex2bin($parts[1]);
        $option=@unserialize($raw,["allowed_classes"=>false]);
        if (!is_array($option)) continue;
        if ($parts[0]==="active_plugins") $active=$option;
        if ($parts[0]==="cron") $cron=$option;
      }
      $roots=["wp-content/plugins","wp-content/mu-plugins"];
      foreach ($roots as $index=>$root) {
        $files=glob($root."/*.php") ?: [];
        if (!$index) $files=array_merge($files,glob($root."/*/*.php") ?: []);
        foreach ($files as $file) {
          if (is_link($file) || !is_readable($file)) continue;
          $contents=file_get_contents($file,false,null,0,8192);
          if (!is_string($contents) || !preg_match("/^[ \\t\\/*#@]*Plugin Name:/mi",$contents)) continue;
          $slug=substr($file,strlen($root)+1);
          if (!preg_match("/^[a-z0-9._-]+(?:\\/[a-z0-9._-]+)?\\.php$/i",$slug)) continue;
          $state=$index?"mu":($active===null?"unknown":(in_array($slug,$active,true)?"active":"inactive_or_network"));
          $version=preg_match("/^[ \\t\\/*#@]*Version:\\s*([0-9][a-z0-9.+_-]{0,31})\\s*(?:$|\\*\\/)/mi",$contents,$m)?$m[1]:"unknown";
          printf("plugin=%s version=%s state=%s\n",$slug,$version,$state);
        }
      }
      foreach (["mrseo_enquiry_cleanup","mrseo_enquiry_cleanup_backlog"] as $hook) {
        $next=null;
        foreach ($cron??[] as $ts=>$events) {
          if (is_int($ts) && is_array($events) && isset($events[$hook]) && ($next===null || $ts<$next)) $next=$ts;
        }
        printf("cron.%s=%s\n",$hook,$next!==null?gmdate("c",$next):($cron===null?"not_verified":"not_scheduled"));
      }' 2>/dev/null
fi
if have crontab; then
  if cron_table=$(crontab -l 2>/dev/null); then
    printf '%s\n' "$cron_table" | awk '!/^[[:space:]]*#/ && /wp-cron\.php|wp[[:space:]].*cron[[:space:]]+event[[:space:]]+run/ {n++} END {printf "visible_user_wp_cron_entries=%d\n",n}'
    unset cron_table
  else
    unknown visible_user_wp_cron_entries
  fi
fi

section database
db "SELECT VERSION(),@@read_only" | awk -F '\t' '
  NF==2 && $1 ~ /^[0-9][0-9A-Za-z.+:~_-]*$/ && $2 ~ /^[01]$/ {print "database_version=" $1 "\ndatabase_connection_read_only=" $2; found=1}
  END {if (!found) print "database_version=not_verified"}'
db "SELECT SUBSTRING(TABLE_NAME,LENGTH('${prefix}')+1),ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('${prefix}posts','${prefix}postmeta','${prefix}options')" |
  awk -F '\t' 'NF==2 && $1 ~ /^(posts|postmeta|options)$/ && $2 ~ /^[a-zA-Z0-9_]+$/ {print "table." $1 ".engine=" $2}'
# Unique, zero-wait lock on the same session; release immediately. No table writes.
db "SET @mrseo_lock=CONCAT('mrseo-audit:',LEFT(REPLACE(UUID(),'-',''),32)); SELECT GET_LOCK(@mrseo_lock,0); SELECT COALESCE(IS_USED_LOCK(@mrseo_lock)=CONNECTION_ID(),0); SELECT RELEASE_LOCK(@mrseo_lock);" |
  awk '/^[01]$/ {v[++n]=$0} END {
    if(n==3) printf "database_lock_acquired=%s same_session=%s released=%s\n",v[1],v[2],v[3];
    else print "database_lock=not_verified";
  }'
unknown wordpress_web_connection_affinity
db "SHOW GLOBAL STATUS WHERE Variable_name IN ('Threads_connected','Threads_running','Max_used_connections','Aborted_connects'); SHOW VARIABLES WHERE Variable_name IN ('max_connections','connect_timeout','wait_timeout');" |
  awk -F '\t' 'NF==2 && $1 ~ /^(Threads_connected|Threads_running|Max_used_connections|Aborted_connects|max_connections|connect_timeout|wait_timeout)$/ && $2 ~ /^[0-9]+$/ {print "db_counter." $1 "=" $2}'

printf 'scope=ssh_visible_cli_and_db_session_only\n'
