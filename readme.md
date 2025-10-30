# Kanboard Plugin Helper

A small local environment to develop and test **[Kanboard](https://kanboard.org/)** plugins safely — no risk to a live instance and no need to configure a remote application.


## Quick start

1. Fork / clone this repository.
2. Start the environment:
   - `docker compose up -d`
3. Watch logs or enter the container if needed:
   - `docker compose logs -f`
   - `docker exec -it kanboard /bin/bash`

First-time default credentials:
- User: `admin`
- Password: `admin`

A sample "HelloWorld" plugin is pre-installed and appears in the installed plugins list. It also adds a small sidebar blurb on the dashboard.


## Developing plugins

- Add a new plugin folder to the repository (same structure as the provided HelloWorld plugin).
- New plugin folders should appear in the installed plugin list automatically.
- If your plugin changes are not visible, try:
  - Clearing Kanboard cache
  - Restarting the container: `docker compose restart`

For details on plugin structure and available hooks, see Kanboard's official docs:
- https://docs.kanboard.org/v1/plugins/


## Tips & Troubleshooting

My primary method of troubleshooting is via logs. You can watch them with `docker compose logs -f`

The compose file shares the `./plugins` folder to the container in readonly mode. I did this because otherwise on Linux the permissions get screwed up while the app is starting.


## Links

- Kanboard: https://kanboard.org/
- Docs: Developing Plugins — https://docs.kanboard.org/v1/plugins/


## Contributing

Contributions and improvements welcome. Open a PR with a clear description of changes.


## License

Kanboard is available under an MIT licence, so is this.
