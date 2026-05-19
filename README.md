# 🛒 Products Inventory API

A lightweight RESTful API for managing a Products inventory, built with **PHP** and **Slim Framework 4**. Data is stored in a JSON file — no database required.

---

## 🚀 Tech Stack

| Technology | Version |
|------------|---------|
| PHP | 8.0.30 |
| Slim Framework | 4.x |
| Storage | JSON File |

---

## ⚙️ Installation & Setup

**1. Clone the repository**
```bash
git clone https://github.com/code-warrior8/products-api.git
cd products-api
```

**2. Install dependencies**
```bash
composer install
```

**3. Start the server**
```bash
php -S localhost:8000 -t .
```

API is now running at `http://localhost:8000` ✅

---

## 📌 API Endpoints

### 1. Create Product
| | |
|--|--|
| **Method** | `POST` |
| **URL** | `/products` |
| **Status** | `201 Created` |

**Request Body:**
```json
{
    "name": "Product Name",
    "description": "Optional description",
    "price": 99.99,
    "quantity": 10
}
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Product created successfully",
    "data": {
        "id": 1,
        "name": "Product Name",
        "description": "Optional description",
        "price": 99.99,
        "quantity": 10,
        "created_at": "2026-05-20 00:15:54"
    }
}
```

---

### 2. Get Product
| | |
|--|--|
| **Method** | `GET` |
| **URL** | `/products/{id}` |
| **Status** | `200 OK` or `404 Not Found` |

**Success Response:**
```json
{
    "status": "success",
    "data": {
        "id": 1,
        "name": "Product Name",
        "price": 99.99,
        "quantity": 10
    }
}
```

**Not Found Response:**
```json
{
    "status": "error",
    "message": "Product not found"
}
```

---

### 3. Update Product
| | |
|--|--|
| **Method** | `PUT` |
| **URL** | `/products/{id}` |
| **Status** | `200 OK` or `404 Not Found` |

**Request Body (partial update allowed):**
```json
{
    "name": "Updated Name",
    "price": 149.99,
    "quantity": 20
}
```

**Success Response:**
```json
{
    "status": "success",
    "message": "Product updated successfully",
    "data": {
        "id": 1,
        "name": "Updated Name",
        "price": 149.99,
        "quantity": 20,
        "updated_at": "2026-05-20 00:22:03"
    }
}
```

---

## ✅ Validation Rules

| Field | Type | Required | Rules |
|-------|------|----------|-------|
| name | string | ✅ Yes | Max 255 characters |
| description | string | ❌ No | Optional |
| price | float | ✅ Yes | Must be positive |
| quantity | integer | ✅ Yes | Must be non-negative |

---

## 📁 Project Structure

```
products-api/
├── src/
│   ├── ProductController.php  # API Logic
│   └── routes.php             # API Routes
├── storage/
│   └── products.json          # Data Storage
├── vendor/                    # Dependencies
├── composer.json
└── index.php                  # Entry Point
```
## 👩‍💻 Author
**Muskan Rajpoot**
Made with ❤️ for Acural Solutions PHP Assessment
