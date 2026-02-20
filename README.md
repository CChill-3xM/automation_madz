# Automation Suite

A simple PHP automation framework for beginners.

## Structure

- `run.php` - Main entry point. Run: `php run.php`
- `tasks/` - Your automation tasks go here
- `src/utils/` - Reusable code and utilities
- `config/config.json` - Configuration settings
- `tests/` - Tests for your automation

## Getting Started

1. Edit `tasks/example.php` with your first automation
2. Run `php run.php` from the command line
3. As you add more tasks, require them in `run.php`
4. Extract reusable code into `src/utils/`

## Example Task

Each task is a simple PHP function:

```php
function myTask() {
    echo "Doing something...\n";
    // Your automation code here
}
```

## Next Steps

- Create more tasks in `tasks/` folder
- Move shared code to `src/utils/`
- Add configuration to `config/config.json`
- Write tests in `tests/` folder
