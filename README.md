<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Company Name Normalizer

**Clean legal-form prefixes out of checkout company names, so every order carries `Company SRL`, not `SC Company SRL`.**

[![Magento](https://img.shields.io/badge/Magento-2.4.5%20–%202.4.6--p15-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.2-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
[![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)](#highlights)

[Highlights](#highlights) · [How matching works](#how-matching-works) · [Screenshots](#screenshots) · [Install](#install) · [Documentation](https://github.com/smcstylus/magento2-company-name-normalizer#readme)

<br>

<a href="media/readme/settings.png"><img src="media/readme/settings.png" alt="Company Name Normalizer settings" width="900"></a>

<sub>The settings: switch it on and list the prefixes to remove, at Default Config or per Store View.</sub>

</div>

---

## Why

Business customers type their company name the way they write it on paper: `SC Northwind
Trading SRL`, `S.C. Northwind Trading SRL`, `sc Northwind Trading SRL`. Invoices, ERP exports and
customer lookups then see the same company under several names. This module removes the prefixes
you list, at checkout, before the address is saved.

## Highlights

<table>
<tr>
<td width="33%" valign="top">

### ✂️ Prefixes you choose
Plain text, one per line or comma-separated (`SC, S.C., Ltd`). No regular expressions to get
wrong.

</td>
<td width="33%" valign="top">

### 🎯 Only at the start
Case-insensitive, and only when the prefix is followed by a space or a dot — `SCA Company SRL`
stays as it is.

</td>
<td width="33%" valign="top">

### 🧾 Billing and shipping
Runs when checkout saves both addresses, and once more when the quote becomes an order.

</td>
</tr>
<tr>
<td valign="top">

### 🏬 Per Store View
Set it at Default Config, override it for any Store View. The quote's store view decides,
guest REST checkout included.

</td>
<td valign="top">

### 🛡️ Never blocks an order
A failure at order time is logged and the address is left unchanged.

</td>
<td valign="top">

### 📚 Leaves history alone
Existing orders and customer address-book records are not rewritten.

</td>
</tr>
</table>

## How matching works

With the prefix `SC`:

| Company name typed at checkout | Saved as |
| --- | --- |
| `SC Northwind Trading SRL` | `Northwind Trading SRL` |
| `sc. Northwind Trading SRL` | `Northwind Trading SRL` |
| `SC.Northwind Trading SRL` | `Northwind Trading SRL` |
| `SCA Northwind Trading SRL` | unchanged — `SC` is not followed by a space or a dot |
| `Northwind SC Trading SRL` | unchanged — not at the start |
| `S.C. Northwind Trading SRL` | unchanged — add `S.C.` as its own entry to clean it too |

## Screenshots

Click any screenshot to view it at full size.

**The Help page in the admin**

<a href="media/readme/help.png"><img src="media/readme/help.png" alt="Company Name Normalizer Help page" width="900"></a>

<sub>Every module ships a Help page with the full guide, and an About page.</sub>

## Requirements

- Magento Open Source 2.4.5 – 2.4.6-p15
- PHP 8.1 – 8.2
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) >= 1.8.4

## Install

```bash
bin/magento module:enable SMCstylus_CompanyNameNormalizer
bin/magento setup:upgrade
bin/magento cache:flush
```

The module does nothing until it is enabled in **Stores → Configuration → SMCstylus →
SMCstylus Company Name Normalizer**. In the admin menu: **SMCstylus Tools → Company Name
Normalizer** — Settings, Help and About.

## Links

- [Repository](https://github.com/smcstylus/magento2-company-name-normalizer)
- [Documentation](https://github.com/smcstylus/magento2-company-name-normalizer#readme)
- [Changelog](https://github.com/smcstylus/magento2-company-name-normalizer/blob/main/CHANGELOG.md)

## License

[MIT](LICENSE) © Mihai Calin Simion · [simion.mihai.calin@gmail.com](mailto:simion.mihai.calin@gmail.com) · [smcstylus.com](https://smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
