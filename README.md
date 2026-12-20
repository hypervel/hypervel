<p align="center"><a href="https://hypervel.org" target="_blank"><img src="https://hypervel.org/logo.png" width="400" alt="Hypervel Logo"></a></p>

<p align="center">
<a href="https://github.com/hypervel/components/actions/workflows/skeletons.yml?query=branch%3A0.4"><img src="https://github.com/hypervel/components/actions/workflows/skeletons.yml/badge.svg?branch=0.4" alt="Build Status"></a>
<a href="https://packagist.org/packages/hypervel/hypervel"><img src="https://img.shields.io/packagist/dt/hypervel/hypervel" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/hypervel/hypervel"><img src="https://img.shields.io/packagist/v/hypervel/hypervel" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/hypervel/hypervel"><img src="https://img.shields.io/packagist/l/hypervel/hypervel" alt="License"></a>
</p>

> [!IMPORTANT]
> This application skeleton is published as a read-only subtree split from **[hypervel/components](https://github.com/hypervel/components)**. All framework development, source code, issues, pull requests, and discussions live there — visit [hypervel/components](https://github.com/hypervel/components) for the full framework overview.

## Getting Started

> [!WARNING]
> This branch contains the ongoing, unreleased work for the Hypervel 0.4 rewrite.
>
> Hypervel 0.4 is not ready for use yet. APIs, behavior, configuration, and package internals may change unexpectedly while the rewrite is still in progress.
>
> If you are experimenting with this branch, see the [0.4 documentation](https://hypervel.org/docs). If you are coming from Laravel, begin with the [porting guide](https://hypervel.org/docs/porting-from-laravel).
>
> Please do not use this branch for projects until a beta release is tagged. If you are experimenting or testing the rewrite, bug reports and feedback are very welcome.

Create a new Hypervel application using Composer's `create-project` command:

```bash
composer create-project hypervel/hypervel example-app "0.4.x-dev"

cd example-app
php artisan serve
```

Once the development server has started, the application will be available at [http://localhost:8000](http://localhost:8000).

For applications with a React frontend, see the official [React starter kit](https://github.com/hypervel/react-starter-kit).

See the [installation documentation](https://hypervel.org/docs/installation) and [starter kit documentation](https://hypervel.org/docs/starter-kits) for complete setup instructions.

## AI-Assisted Development

[Hypervel Boost](https://github.com/hypervel/boost) gives AI coding agents Hypervel-specific documentation, tools, and guidelines for the packages installed in your application. Install Boost as a development dependency, then run its installer:

```bash
composer require hypervel/boost --dev

php artisan boost:install
```

Boost can search version-specific documentation, inspect your application, query its database, read browser logs, generate tests, and execute code through Tinker. Its guidelines help coding agents follow Hypervel conventions.

## Resources

- [Documentation](https://hypervel.org/docs)
- [Framework Repository & Issues](https://github.com/hypervel/components)
- [GitHub Discussions](https://github.com/hypervel/components/discussions)
- [Contribution Guide](https://hypervel.org/docs/contributions)
- Security vulnerabilities: report privately by emailing Albert Chen at [albert@hypervel.org](mailto:albert@hypervel.org) instead of opening a public issue or discussion.

## License

The Hypervel framework is open-sourced software licensed under the [MIT license](https://github.com/hypervel/hypervel/blob/0.4/LICENSE).
