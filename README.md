# SMMPANELVI — Official SMM API v2 SDK Examples (PHP, Python & Node.js)

Official, lightweight API v2 integration examples for **[SMMPANELVI](https://smmpanelvi.com/en)** — a Direct Global Main SMM Panel Provider serving Worldwide Resellers, Agencies, and Creators.

- **Global Portal (EN / USD):** https://smmpanelvi.com/en
- **Live Wholesale Services Catalog:** https://smmpanelvi.com/en/services
- **Full API v2 Documentation:** https://smmpanelvi.com/en/api
- **API Endpoint:** `POST https://smmpanelvi.com/api/v2`

## Supported Capabilities
- **Platforms:** TikTok, Instagram, YouTube, Facebook, Telegram, X (Twitter), Spotify, Website Traffic.
- **Reseller Features:** Standard SMM API v2, Wholesale Reseller Tiers, White-Label Child Panels, Auto-Refill, and Auto-Refund.
- **24/7 Automated Deposits:** Crypto (USDT, BTC, ETH, TON, SOL), Binance Pay (0% gas fee), and regional bank transfers.

## API v2 Quick Reference

| Action | Method | Required Parameters | Description |
|---|---|---|---|
| `services` | `POST` | `key`, `action=services` | Fetch all active services & wholesale rates |
| `add` | `POST` | `key`, `action=add`, `service`, `link`, `quantity` | Place a new SMM order |
| `status` | `POST` | `key`, `action=status`, `order` (or `orders`) | Check single or batch order status |
| `refill` | `POST` | `key`, `action=refill`, `order` | Trigger 1-click Refill warranty |
| `cancel` | `POST` | `key`, `action=cancel`, `orders` | Request cancellation for supported orders |
| `balance` | `POST` | `key`, `action=balance` | Retrieve current wallet balance & currency |

## Quick Start Examples
- **PHP:** [`examples/php/client.php`](examples/php/client.php)
- **Python:** [`examples/python/client.py`](examples/python/client.py)
- **Node.js:** [`examples/nodejs/client.js`](examples/nodejs/client.js)

> Get your API Key from **Dashboard → API** after creating a free account at [smmpanelvi.com/en](https://smmpanelvi.com/en).
