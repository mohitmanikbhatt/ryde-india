# Contributing to Ryde India

Thank you for your interest in improving **Ryde India**!

## Getting Started

1. Fork the repository and clone your fork locally.
2. Set up the app using XAMPP (`carrental/sqlfile/carrental.sql`) or Docker (`Dockerfile`).
3. Create a feature branch:
   ```bash
   git checkout -b feat/your-feature-name
   ```
4. Make your changes cleanly, keeping existing coding conventions and PDO prepared statements intact.
5. Verify PHP syntax across all files before committing:
   ```bash
   find carrental -name "*.php" -print0 | xargs -0 -n1 php -l
   ```
6. Open a Pull Request describing what changed and how it was tested.
