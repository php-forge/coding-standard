<!-- markdownlint-disable MD041 -->
<p align="center">
    <a href="https://github.com/php-forge/coding-standard" target="_blank">
      <img src="https://avatars.githubusercontent.com/u/103309199?s=400&u=ca3561c692f53ed7eb290d3bb226a2828741606f&v=4" width="30%" alt="PHP Forge">
    </a>
    <h1 align="center">Coding Standard</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <strong>Coding Standard shares PER-CS 3.0 rules for ECS, Rector migrations and a StyleCI configuration across PHP projects through Composer, and selects the profile from each project's minimum PHP version.</strong>
</p>

## Features

<picture>
    <source media="(min-width: 768px)" srcset="https://raw.githubusercontent.com/php-forge/coding-standard/main/docs/svgs/features.svg">
    <img src="https://raw.githubusercontent.com/php-forge/coding-standard/main/docs/svgs/features-mobile.svg" alt="Coding Standard features: Composer distribution, ECS and Rector configuration, independent configurations, and scaffold provider." style="width: 100%;">
</picture>

## Requirements

- PHP 8.1 or later.

## Installation

```bash
composer require --dev php-forge/coding-standard:^0.5
```

## Quick start

Create `ecs.php` in the project root:

```php
<?php

declare(strict_types=1);

use PHPForge\CodingStandard\Linter;

return Linter::AUTO->ecs(__DIR__);
```

Create `rector.php` next to it:

```php
<?php

declare(strict_types=1);

use PHPForge\CodingStandard\Linter;

return Linter::AUTO->rector(__DIR__);
```

Preview the changes, then apply them:

```bash
vendor/bin/rector process --dry-run
vendor/bin/ecs check
vendor/bin/rector process
vendor/bin/ecs check --fix
```

`Linter::AUTO` reads the minimum PHP version from your `composer.json`, so a project that requires `>=8.1` gets the PHP
8.1 rules on any machine. Both files include `src/` and `tests/` when they exist.

## Documentation

Guides for installing the package and configuring the shared rules.

- 📚 [Installation](https://github.com/php-forge/coding-standard/blob/main/docs/installation.md)
- ⚙️ [Configuration](https://github.com/php-forge/coding-standard/blob/main/docs/configuration.md)
- ⬆️ [Upgrade guide](UPGRADE.md)

The guides and the [API reference](https://yii2-framework.github.io/docs/extensions/coding-standard/reference/)
generated from the PHPDoc in `src/` are published at
<https://yii2-framework.github.io/docs/extensions/coding-standard/>.

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://github.com/yii2-framework/docs/blob/main/src/content/docs/project/ai-agents.md) covers skill
installation, client setup and verification.

- 🤖 [`php-forge-coding-standard` skill](https://github.com/php-forge/coding-standard/blob/main/docs/agents.md): ECS and
  Rector configuration.

See the [repository guides](#documentation), the [skill source](skills/php-forge-coding-standard/SKILL.md), the source
configuration and the [changelog](CHANGELOG.md).

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.1-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.1/en.php)
[![Latest Stable Version](https://img.shields.io/packagist/v/php-forge/coding-standard.svg?style=for-the-badge&logo=packagist&logoColor=white&label=Stable)](https://packagist.org/packages/php-forge/coding-standard)
[![Total Downloads](https://img.shields.io/packagist/dt/php-forge/coding-standard.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/php-forge/coding-standard)

## Project status

[![Quality](https://img.shields.io/github/actions/workflow/status/php-forge/coding-standard/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/php-forge/coding-standard/actions/workflows/quality.yml)
[![StyleCI](https://img.shields.io/badge/dynamic/xml?url=https%3A%2F%2Fgithub.styleci.io%2Frepos%2F1141292628%2Fshield%3Fbranch%3Dmain&query=%2F%2F*%5Blocal-name%28%29%3D%27text%27%5D%5B2%5D&label=StyleCI&style=for-the-badge&logo=github&logoColor=white&color=4F5D95)](https://github.styleci.io/repos/1141292628?branch=main)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/php-forge/coding-standard/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/php-forge/coding-standard)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/php-forge/coding-standard/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/php-forge/coding-standard/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
