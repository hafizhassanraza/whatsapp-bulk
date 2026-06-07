# WhatsApp Bulk Messaging

A Laravel application to save contacts and send WhatsApp messages in bulk using a scanned WhatsApp account. Built on top of the Baileys WhatsApp Web API (same engine as the reference `laravel-whatsapp-server` project).

## Features

- **Contact Management** — Add, edit, and delete contacts
- **WhatsApp Account Scanning** — Connect WhatsApp via QR code (Linked Devices)
- **Bulk Messaging** — Send messages to multiple selected contacts at once
- **Message History** — Track sent messages and their status

## Architecture

```
[Laravel App - whatsapp-bulk]          [Node.js Baileys API - backend/]
  ├── Contacts (CRUD)                    ├── Sessions (QR scan / auth)
  ├── Devices (WhatsApp accounts)        ├── Messages (send / bulk send)
  ├── Messages (send + history)    HTTP  └── Prisma (session store)
  └── MySQL (whatsapp_bulk)                  MySQL (baileys_api)
```

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL (Laragon)
- Two MySQL databases: `whatsapp_bulk` and `baileys_api`

## Setup

### 1. Create databases

In MySQL (phpMyAdmin or HeidiSQL):

```sql
CREATE DATABASE whatsapp_bulk;
CREATE DATABASE baileys_api;
```

### 2. Laravel setup

```bash
cd C:\laragon\www\whatsapp-bulk
composer install
cp .env.example .env   # if needed
php artisan key:generate
php artisan migrate
```

Update `.env`:

```env
APP_URL=http://whatsapp-bulk.test
DB_DATABASE=whatsapp_bulk
URL_WA_SERVER=http://localhost:3000
REGIONAL=92
```

`REGIONAL` is the country code used when phone numbers start with `0` (e.g. `03001234567` → `923001234567`).

### 3. Node.js Baileys backend

```bash
cd backend
npm install
npx prisma generate
npx prisma db push
npm run build
npm start
```

The API runs at `http://localhost:3000`.

### 4. Run Laravel

Use Laragon to serve `whatsapp-bulk.test`, or:

```bash
php artisan serve
```

## Usage

1. **Add WhatsApp Account** — Go to WhatsApp Accounts → Add Account → Scan QR with your phone
2. **Add Contacts** — Go to Contacts → Add Contact with name and phone number
3. **Send Messages** — Go to Messages → Send Message → Select account, write message, pick contacts

## API Endpoints (Node backend)

| Method | Path | Description |
|--------|------|-------------|
| POST | `/sessions/add` | Create session, return QR code |
| GET | `/sessions/:id/status` | Check connection status |
| DELETE | `/sessions/:id` | Disconnect session |
| POST | `/:sessionId/messages/send` | Send single message |
| POST | `/:sessionId/messages/send/bulk` | Send bulk messages |

## Project Structure

```
whatsapp-bulk/
├── app/
│   ├── Http/Controllers/   # Device, Contact, Message controllers
│   ├── Models/             # Device, Contact, WaMessage
│   └── Services/           # WhatsAppService (API client)
├── backend/                # Node.js Baileys API (from reference project)
├── config/whatsapp.php     # WhatsApp configuration
├── database/migrations/    # devices, contacts, wa_messages tables
└── resources/views/        # Blade UI
```

## Reference

This project reuses the WhatsApp scanning and messaging engine from:
`C:\laragon\www\laravel-whatsapp-server`

The reference project uses CRUDBooster admin; this project provides a modern Laravel 12 UI focused on contacts and bulk messaging.
