# Web Toolbox — 7 everyday web tools in one panel

A dashboard of small, fast browser tools with a shared design, light/dark themes and live weather on the home screen. Plain HTML, CSS and JavaScript, no build step.

**Live demo:** [ziso96.github.io/web-toolbox/](https://ziso96.github.io/web-toolbox/)

![Web Toolbox screenshot](docs/screenshot.png)

## Tools

| Tool | Folder | Also available as a standalone repo |
|---|---|---|
| Calculator | `calc/` | [web-calculator](https://github.com/ziso96/web-calculator) |
| Currency converter | `exchange/` | [web-currency-converter](https://github.com/ziso96/web-currency-converter) |
| Timer | `timer/` | [web-timer](https://github.com/ziso96/web-timer) |
| Countdown | `countdown/` | [web-countdown](https://github.com/ziso96/web-countdown) |
| QR code generator | `qr/` | [web-qr-generator](https://github.com/ziso96/web-qr-generator) |
| Image cropper | `resizer/` | [web-image-resizer](https://github.com/ziso96/web-image-resizer) |
| Reminders | `notes/` | [web-reminders](https://github.com/ziso96/web-reminders) |

The home screen shows the current weather for your location via the free [Open-Meteo](https://open-meteo.com/) API (no key needed).

The currency converter can load daily rates from [Exchange Rate API](https://www.exchangerate-api.com), also without a key, when you press **Use live rates**.

## Run

Open `index.html` in a browser, or serve the folder with any web server. Reminders need PHP (`notes/reminders.php` stores them in `notes/reminders.json`); every other tool is fully static.

## License

[MIT](LICENSE)
