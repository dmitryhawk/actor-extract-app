# Actor Extract App

A Laravel application that extracts actor information from descriptions using OpenAI API.

## Features

- **Actor Management**: Create, view, and manage actor profiles
- **AI-Powered Extraction**: Automatically extract actor details from text descriptions using OpenAI API
- **Data Validation**: Ensures required fields (first name, last name, address) are present
- **Duplicate Prevention**: Prevents duplicate actors based on description content
- **Modern UI**: Built with Tailwind CSS 4 and responsive design
- **API Endpoints**: RESTful API for integration with other applications

## Technology Stack

- **Backend**: Laravel 12
- **Frontend**: Tailwind CSS 4, Vite
- **Database**: MySQL
- **AI Integration**: OpenAI API (GPT-3.5-turbo)
- **Testing**: PHPUnit with MySQL test database
- **Package Manager**: Composer (PHP), pnpm (Node.js)

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- pnpm
- MySQL 8.0+
- OpenAI API Key

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd actor-extract-app
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   pnpm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure environment variables**
   Edit `.env` file and set:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=actor_extract_app
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   
   OPENAI_API_KEY=your_openai_api_key
   ```

6. **Create database**
   ```bash
   mysql -u root -p -e "CREATE DATABASE actor_extract_app;"
   ```

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Build assets**
   ```bash
   pnpm run build
   ```

## Usage

### Development Server

Start the Laravel development server:
```bash
php artisan serve
```

Start Vite for hot reloading:
```bash
pnpm run dev
```

The application will be available at `http://localhost:8000`

### Adding Actors

1. Navigate to the main page
2. Click "Add Actor" button
3. Fill in the email and actor description
4. The system will automatically extract:
   - First Name
   - Last Name
   - Address
   - Height (cm)
   - Weight (kg)
   - Gender (male/female/other)
   - Age

### API Endpoints

#### Get Prompt Validation
```
GET /api/actors/prompt-validation
```

Returns the validation prompt used for OpenAI API:
```json
{
  "success": true,
  "message": "Success",
  "data": {
    "message": "text_prompt"
  }
}
```

## Testing

The application uses PHPUnit for testing with MySQL as the test database.

### Test Database Setup

1. Create test database:
   ```bash
   mysql -u root -p -e "CREATE DATABASE actor_extract_app_test;"
   ```

2. Run migrations for test database:
   ```bash
   php artisan migrate:fresh --env=testing
   ```

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

### Test Coverage

- **Unit Tests**: Actor model functionality, data validation
- **Feature Tests**: Web routes, API endpoints, user interface
- **Database Tests**: MySQL integration, migrations, constraints

## Database Schema

### Actors Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| email | string | Unique email address |
| description | longtext | Actor description |
| description_sha256 | binary(32) | SHA256 hash of description (auto-generated) |
| first_name | string | Actor's first name |
| last_name | string | Actor's last name |
| address | string | Actor's address |
| gender | enum | male, female, other |
| height | unsignedSmallInteger | Height in centimeters |
| weight | unsignedSmallInteger | Weight in kilograms |
| age | unsignedTinyInteger | Age in years |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

### Indexes

- `actors_email_unique`: Unique index on email
- `uniq_description_sha256`: Unique index on description SHA256 hash

## Configuration

### OpenAI Configuration

The application uses the `openai-php/client` library. Configuration is in `config/openai.php`:

```php
return [
    'api_key' => env('OPENAI_API_KEY'),
    'organization' => env('OPENAI_ORGANIZATION'), // Optional
    'base_uri' => env('OPENAI_BASE_URI'), // Optional
];
```

### Tailwind CSS 4

The application uses Tailwind CSS 4 with Vite integration. Configuration is in `vite.config.js`:

```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

## Error Handling

- **Duplicate Descriptions**: Prevents adding actors with identical descriptions
- **Missing Required Fields**: Validates that first name, last name, and address are present
- **OpenAI API Errors**: Handles API rate limits and connection issues
- **Database Constraints**: Proper error messages for unique constraint violations

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).