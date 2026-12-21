# blaze-blocksy

Blaze Commerce's shared Blocksy child theme, used across client sites.

## This repo is public
Every commit is public, and stays in git history (and in forks) after the file is deleted. Theme release zips also ship `docs/` and `tests/` to client sites. So:

- Never commit order data from any site, staging and test orders included: no keyed order URLs, no `wc_order_` keys, no order numbers tied to a real site, no customer names, emails, phones or addresses, no card details. Use made-up data (order `#1234`, `customer@example.com`).
- Never commit credentials: API keys, WooCommerce REST keys (`ck_`/`cs_`), passwords, tokens. Use placeholders.
- Refer to a client's staging or live site by the project name, not its hostname.
- Analysis and test notes from a real site belong in the client's folder in `blaze-clients` (private), not here.

## Secret scan
`.github/workflows/secret-scan.yml` runs gitleaks (default rules plus `.gitleaks.toml`) on the commits each PR or push to main adds. If it flags something, take it out of the branch's commits (amend or rebase), not just the latest file, before merging. Don't allowlist a real finding.
