# Blog API - Laravel REST API

A simple blog system REST API built with **Laravel 12**, **PHP 8.2**, **MySQL**, **Laravel Sanctum** (token authentication), and **Spatie Laravel Permission** (roles & permissions).

## Features

- User registration & login with token-based authentication (Sanctum)
- Role-based access control (Admin, Editor, User) via Spatie Permission
- Full CRUD for Posts, Categories, Tags, and Comments
- Posts support categories, tags (many-to-many), and comments
- Pagination, filtering, and search on posts
- Public read access; authenticated write access
- Sample data seeded for quick testing

---

## Requirements

- PHP >= 8.2
- Composer
- MySQL >= 5.7
- PHP Extensions: mbstring, xml, curl, zip, mysql, bcmath, tokenizer

---

## Installation

### 1. Extract/Unzip the project

```bash
unzip blog-api.zip
cd blog-api
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your MySQL credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_api
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Create the MySQL database

```sql
CREATE DATABASE blog_api;
```

### 5. Run migrations and seeders

```bash
php artisan migrate --seed
```

This will create all tables and seed sample data including:
- **Admin user**: `admin@example.com` / `password`
- **Regular user**: `user@example.com` / `password`
- 3 categories, 5 tags, 2 sample posts, and 2 comments
- Roles: admin, editor, user (with appropriate permissions)

### 6. Start the development server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000/api`

---

## Seeded Users

| Email | Password | Role |
|---|---|---|
| admin@example.com | password | admin |
| user@example.com | password | user |

---

## API Endpoints

**Base URL:** `http://localhost:8000/api`

All requests should include:
```
Accept: application/json
Content-Type: application/json
```

For authenticated endpoints, include:
```
Authorization: Bearer {your_token}
```

---

### Authentication

#### 1. Register

```
POST /api/register
```

**Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
    "message": "User registered successfully.",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2026-02-25T12:00:00.000000Z",
        "updated_at": "2026-02-25T12:00:00.000000Z"
    },
    "token": "1|abc123..."
}
```

#### 2. Login

```
POST /api/login
```

**Body:**
```json
{
    "email": "admin@example.com",
    "password": "password"
}
```

**Response (200):**
```json
{
    "message": "Login successful.",
    "user": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@example.com"
    },
    "token": "2|xyz789..."
}
```

#### 3. Logout (Auth Required)

```
POST /api/logout
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "message": "Logged out successfully."
}
```

#### 4. Get Current User (Auth Required)

```
GET /api/me
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "user": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@example.com",
        "roles": [...],
        "permissions": [...]
    }
}
```

---

### Categories

#### 5. List All Categories (Public)

```
GET /api/categories
```

**Response (200):**
```json
{
    "categories": [
        {
            "id": 1,
            "name": "Technology",
            "slug": "technology",
            "description": "Tech related posts",
            "posts_count": 2
        }
    ]
}
```

#### 6. Get Single Category (Public)

```
GET /api/categories/{id}
```

**Response (200):**
```json
{
    "category": {
        "id": 1,
        "name": "Technology",
        "slug": "technology",
        "description": "Tech related posts",
        "posts_count": 2
    }
}
```

#### 7. Create Category (Auth Required)

```
POST /api/categories
Authorization: Bearer {token}
```

**Body:**
```json
{
    "name": "Science",
    "description": "Science articles"
}
```

**Response (201):**
```json
{
    "category": {
        "id": 4,
        "name": "Science",
        "slug": "science",
        "description": "Science articles"
    }
}
```

#### 8. Update Category (Auth Required)

```
PUT /api/categories/{id}
Authorization: Bearer {token}
```

**Body:**
```json
{
    "name": "Updated Name",
    "description": "Updated description"
}
```

**Response (200):**
```json
{
    "category": {
        "id": 4,
        "name": "Updated Name",
        "slug": "updated-name",
        "description": "Updated description"
    }
}
```

#### 9. Delete Category (Auth Required)

```
DELETE /api/categories/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "message": "Category deleted successfully."
}
```

---

### Tags

#### 10. List All Tags (Public)

```
GET /api/tags
```

**Response (200):**
```json
{
    "tags": [
        {
            "id": 1,
            "name": "Laravel",
            "slug": "laravel",
            "posts_count": 2
        }
    ]
}
```

#### 11. Get Single Tag (Public)

```
GET /api/tags/{id}
```

#### 12. Create Tag (Auth Required)

```
POST /api/tags
Authorization: Bearer {token}
```

**Body:**
```json
{
    "name": "Docker"
}
```

**Response (201):**
```json
{
    "tag": {
        "id": 6,
        "name": "Docker",
        "slug": "docker"
    }
}
```

#### 13. Update Tag (Auth Required)

```
PUT /api/tags/{id}
Authorization: Bearer {token}
```

**Body:**
```json
{
    "name": "Kubernetes"
}
```

#### 14. Delete Tag (Auth Required)

```
DELETE /api/tags/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "message": "Tag deleted successfully."
}
```

---

### Posts

#### 15. List All Posts (Public)

```
GET /api/posts
```

**Query Parameters (all optional):**

| Parameter | Type | Description |
|---|---|---|
| status | string | Filter by `draft` or `published` |
| category_id | integer | Filter by category ID |
| tag_id | integer | Filter by tag ID |
| search | string | Search posts by title |
| per_page | integer | Results per page (default: 15) |
| page | integer | Page number |

**Example:**
```
GET /api/posts?status=published&category_id=1&search=Laravel&per_page=10&page=1
```

**Response (200):** Paginated response with posts including user, category, tags, and comments_count.

#### 16. Get Single Post (Public)

```
GET /api/posts/{id}
```

**Response (200):**
```json
{
    "post": {
        "id": 1,
        "user_id": 1,
        "category_id": 1,
        "title": "Getting Started with Laravel",
        "slug": "getting-started-with-laravel",
        "excerpt": "A beginner guide to Laravel framework.",
        "body": "Full post body...",
        "featured_image": null,
        "status": "published",
        "published_at": "2026-02-25T12:00:00.000000Z",
        "user": { "id": 1, "name": "Admin User", "email": "admin@example.com" },
        "category": { "id": 1, "name": "Technology", "slug": "technology" },
        "tags": [
            { "id": 1, "name": "Laravel", "slug": "laravel" },
            { "id": 2, "name": "PHP", "slug": "php" }
        ],
        "comments": [
            {
                "id": 1,
                "body": "Great introduction to Laravel!",
                "user": { "id": 2, "name": "Regular User" }
            }
        ]
    }
}
```

#### 17. Create Post (Auth Required)

```
POST /api/posts
Authorization: Bearer {token}
```

**Body:**
```json
{
    "title": "My New Blog Post",
    "excerpt": "A short summary of the post",
    "body": "The full content of the blog post goes here...",
    "category_id": 1,
    "featured_image": "https://example.com/image.jpg",
    "status": "published",
    "tags": [1, 3, 5]
}
```

**Required fields:** `title`, `body`
**Optional fields:** `excerpt`, `category_id`, `featured_image`, `status` (draft/published), `tags` (array of tag IDs)

**Response (201):** Returns the created post with user, category, and tags.

#### 18. Update Post (Auth Required - Author or Admin only)

```
PUT /api/posts/{id}
Authorization: Bearer {token}
```

**Body (all fields optional):**
```json
{
    "title": "Updated Title",
    "excerpt": "Updated excerpt",
    "body": "Updated body content",
    "category_id": 2,
    "status": "published",
    "tags": [1, 2]
}
```

#### 19. Delete Post (Auth Required - Author or Admin only)

```
DELETE /api/posts/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "message": "Post deleted successfully."
}
```

---

### Comments

#### 20. List Comments for a Post (Public)

```
GET /api/posts/{post_id}/comments
```

**Response (200):** Paginated list of comments with user info.

#### 21. Create Comment (Auth Required)

```
POST /api/posts/{post_id}/comments
Authorization: Bearer {token}
```

**Body:**
```json
{
    "body": "This is a great post!"
}
```

**Response (201):**
```json
{
    "comment": {
        "id": 3,
        "post_id": 1,
        "user_id": 1,
        "body": "This is a great post!",
        "user": { "id": 1, "name": "Admin User" }
    }
}
```

#### 22. Update Comment (Auth Required - Author or Admin only)

```
PUT /api/posts/{post_id}/comments/{comment_id}
Authorization: Bearer {token}
```

**Body:**
```json
{
    "body": "Updated comment text"
}
```

#### 23. Delete Comment (Auth Required - Author or Admin only)

```
DELETE /api/posts/{post_id}/comments/{comment_id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "message": "Comment deleted successfully."
}
```

---

## Postman Quick Start

1. **Register or Login** to get a Bearer token
2. Set a Postman **Environment Variable** `token` with the token value
3. For authenticated requests, add header: `Authorization: Bearer {{token}}`
4. Set header: `Accept: application/json` on all requests
5. Set header: `Content-Type: application/json` on POST/PUT requests

### Suggested Test Flow:

1. `POST /api/login` with `admin@example.com` / `password` - save the token
2. `GET /api/categories` - list categories
3. `POST /api/categories` - create a category
4. `POST /api/tags` - create a tag
5. `GET /api/posts` - list all posts
6. `POST /api/posts` - create a new post with tags
7. `GET /api/posts/1` - view post with comments
8. `POST /api/posts/1/comments` - add a comment
9. `PUT /api/posts/1` - update a post
10. `DELETE /api/posts/1/comments/1` - delete a comment
11. `POST /api/logout` - logout

---

## Roles & Permissions

| Role | Permissions |
|---|---|
| **admin** | All permissions (create/edit/delete posts, categories, tags, comments, manage users) |
| **editor** | Create/edit/delete posts, create/edit categories, create/edit tags, create/edit/delete comments |
| **user** | Create/edit posts, create/edit/delete comments |

---

## Tech Stack

- **Framework:** Laravel 12.x
- **PHP:** 8.2
- **Database:** MySQL
- **Authentication:** Laravel Sanctum (token-based)
- **Authorization:** Spatie Laravel Permission
- **API Format:** JSON REST API
