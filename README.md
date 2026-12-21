# Mikhail Polivakha

Static speaker portfolio built with Astro and TypeScript. Use Node.js 24 and npm.

```sh
npm ci
npm run dev
```

Open [localhost:4321](http://localhost:4321). Run `npm run check` for type checks, `npm run build` to generate `dist/`, and `npm run preview` to serve that build locally. Set `SITE_URL` to the final public origin when building for deployment so canonical and social preview URLs use the correct domain.

## Updating the site

- Edit the featured recordings, profiles and short biography in `src/profile.ts`. The first recording powers the main play button.
- Edit the open-source examples, article list and personal introduction in [the page components](src/components/).
- The event and publication marks in `src/assets/` come from [Spring I/O](https://springio.net/_astro/logo-spring-io-white.CyHtbieA.svg), [Devoxx](https://devoxx.be/assets/img/devoxx-wordmark-white.png) and [Foojay](https://foojay.io/images/foojay-logo.png). Fonts are bundled locally. The YouTube player loads only after a visitor chooses a recording.
