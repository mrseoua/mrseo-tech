# CI verification by change scope

Every pull request runs the existing static PHP, international SEO and release-safety checks. Browser jobs select a lane from the actual Git diff. PR authors do not select coverage with a label or a workflow input.

| Scope | Browser coverage |
| --- | --- |
| Isolated demos | Five Signature previews at five viewport widths. Verify layout, animation, FAQ, links, CTA, noindex and no-store. Compare sitemap and representative active routes across all 21 locales against the base WordPress theme after exercising the previews. |
| Individual services | Every affected service and its related catalogue or language counterparts, at 360, 390, 1440 and 1920 px. The exact stylesheet-to-route mappings are in `scripts/ci-scope.cjs`. |
| Full | All existing market and specialist checks. Four market shards cover the original locale suites. Four separate core shards each run one of the existing viewport profiles, including the corresponding Horoshop and WebDev scenarios. |

The scoped lanes apply only to modifications of files with known dependencies. A change to routing, shared templates, SEO, language or market data, analytics, contact handling, the test harness or a workflow takes the full lane. Unknown files, renames, additions, deletions, mixed demo/service changes and missing diff data also take the full lane.

Browser jobs share the pinned Playwright setup and caches for npm tarballs and Chromium. WordPress, database state and test credentials are provisioned afresh for each job. The theme deployment keeps its pre-deploy syntax checks and post-transfer checksum. Live responsive and Signature checks start after a successful deployment. The manual browser benchmark compares lanes in isolated WordPress; PR scope still comes from Git.

For a focused live recheck the SEO workflow accepts international, Moldova or Signature as a manual target. Automatic successful deployments still run all live checks.
