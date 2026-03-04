# SERP Checker

Simple Laravel application that checks the Google SERP position of a domain using the DataForSEO API.

---

# Requirements

- PHP 8.2+
- Composer
- Node.js 22.12.0+
- DataForSEO account

---

# Installation

### 1. Clone the repository

```bash
git clone https://github.com/KDarunchik/serp-checker.git
cd serp-checker
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Configure environment
Copy .env.example to .env:

```bash
cp .env.example .env
```

Add your DataForSEO credentials:
```env
DATAFORSEO_LOGIN=your_login@email.com
DATAFORSEO_PASSWORD=your_api_password
```

### 5. Generate application key

```bash
cp .env.example .env
```

### 6. Run Vite (frontend assets)

```bash
npm run dev
```

### 7. Start the development server

```bash
php artisan serve
```

The application will be available at:
```
http://127.0.0.1:8000
```
