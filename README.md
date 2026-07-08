# Gym Member API

A Laravel-based REST API for managing gym members, memberships, payments, and invoices — including automated monthly billing generation.

## API Structure

The API is organized into the following resource groups:

### Authentication

| Method | Endpoint  | Description       |
| ------ | --------- | ----------------- |
| POST   | `/login`  | Authenticate user |
| POST   | `/logout` | End user session  |

### Membership

| Method | Endpoint            | Description             |
| ------ | ------------------- | ----------------------- |
| GET    | `/memberships`      | List all memberships    |
| POST   | `/memberships`      | Create a new membership |
| PUT    | `/memberships/{id}` | Update a membership     |
| DELETE | `/memberships/{id}` | Delete a membership     |

### Member

| Method | Endpoint        | Description         |
| ------ | --------------- | ------------------- |
| GET    | `/members`      | List all members    |
| POST   | `/members`      | Create a new member |
| PUT    | `/members/{id}` | Update member data  |
| DELETE | `/members/{id}` | Delete a member     |

### Payment

| Method | Endpoint    | Description             |
| ------ | ----------- | ----------------------- |
| POST   | `/payments` | Record a member payment |

### Invoices

| Method | Endpoint    | Description   |
| ------ | ----------- | ------------- |
| GET    | `/invoices` | List invoices |

## Running the Application

### Local Development

```bash
php artisan serve
```

By default the app will be available at `http://127.0.0.1:8000`.

## Running the Cron Job (billing:generate)

The `billing:generate` Artisan command is responsible for automatically generating monthly invoices for active members. It runs through Laravel's **Task Scheduler**, which only requires a single cron entry on the server.
