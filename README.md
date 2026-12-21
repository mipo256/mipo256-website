# Mikhail Polivakha

Static speaker portfolio built with Astro and TypeScript. Use Node.js 24 and npm.

```sh
npm ci
npm run dev
```

Open [localhost:4321](http://localhost:4321). Run `npm run check` for type checks, `npm run build` to generate `dist/`, and `npm run preview` to serve that build locally. Set `SITE_URL` to the final public origin when building for deployment so canonical and social preview URLs use the correct domain.

## WordPress.com deployment

[Publish Website](.github/workflows/wpcom.yml) builds a small [WordPress plugin](wordpress/mipo256-portfolio.php) around the Astro site. The plugin serves the portfolio at the homepage. Other URLs keep using the active theme. The homepage is maintained here in GitHub and skips the theme's header and footer, including plugins that rely on those hooks.

1. In GitHub, set the Actions **repository variable** `SITE_URL` to your public origin, including `https://`, for canonical and social preview links. Leave off the plugin path.
2. Push the workflow and plugin to `master`. In the [WordPress.com Hosting Dashboard](https://wordpress.com/sites), select the target site, open **Deployments**, and authorize the WordPress.com GitHub app for `mipo256/mipo256-website` if needed.
3. Configure the repository with branch `master`, destination **`/wp-content/plugins/mipo256-portfolio`**, and **Advanced** mode. Select the existing `.github/workflows/wpcom.yml`. The destination must match the asset path in `build:wpcom`.
4. Start with **Manual** deployment and trigger the first deployment from WordPress.com. After it succeeds, activate **Mikhail Polivakha Portfolio** under **Plugins → Installed Plugins**. Deactivate it to restore the previous homepage.

With **Automatic** deployments enabled, a push to `master` starts the workflow. WordPress.com takes the artifact named `wpcom` and copies its contents to the configured destination. GitHub's **Run workflow** button can test the build, but does not publish to WordPress.com.

Run `npm run build:wpcom` locally to inspect `build/wpcom/`. The PHP file, HTML, favicon and compiled assets go at the artifact root. Keep the generated folder out of Git.

See the [WordPress.com deployment guide](https://wordpress.com/support/github-deployments/) and [workflow recipes](https://wordpress.com/support/github-deployments/workflow-recipes/).

## Updating the site

- Edit the featured recordings, profiles and short biography in `src/profile.ts`. The first recording powers the main play button.
- Edit the open-source examples, article list and personal introduction in [the page components](src/components/).
- The event and publication marks in `src/assets/` come from [Spring I/O](https://springio.net/_astro/logo-spring-io-white.CyHtbieA.svg), [Devoxx](https://devoxx.be/assets/img/devoxx-wordmark-white.png) and [Foojay](https://foojay.io/images/foojay-logo.png). Fonts are bundled locally. The YouTube player loads only after a visitor chooses a recording.
