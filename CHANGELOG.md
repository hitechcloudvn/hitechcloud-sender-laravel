# Changelog

All notable changes to `hitechcloud/sender-laravel` are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [0.1.0] - 2026-12-27

### Added
- Service provider with auto-discovery, configuration file `config/hitechcloud-sender.php` and `HiTechCloudSender` facade.
- Artisan commands `hitechcloud:sender:ping` and `hitechcloud:sender:endpoints` (44 endpoints).
- Webhook signature middleware `hitechcloud.sender.webhook`.
- Support for Laravel 10, 11 and 12 on PHP 8.2+.
