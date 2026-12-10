# ProjeX

A project management web app for teams who want a simpler, more flexible way to organise tasks and collaborate. ProjeX focuses on user experience: each member can customise the project layout to fit their own workflow.

Developed for the *Database and Web Applications Laboratory* (LBAW) course at FEUP.

---

## Features

- **Projects:** create, edit, archive and favourite projects; public or private projects; leave a project.
- **Tasks:** organised in task tables, with drag-and-drop reordering across tables. Priorities, deadlines, assignees, comments, completion, search, filtering by priority, a table view and a Task Hub that gathers tasks from all your projects.
- **Teams and roles:** invitations by email, project coordinators and members, member permissions, coordinator hand-over and member removal.
- **Real-time notifications** (Pusher) for task assignments, completed tasks, accepted invitations and coordinator changes.
- **Project forum** for team discussions.
- **Project timeline** with charts of project activity (Chart.js).
- **Customisable layout:** each member chooses which components appear on the project page, and where.
- **Accounts:** registration, login, password recovery, profiles and account deletion (personal data removed, shared content anonymised).
- **Administration:** browse, create, edit, block, unblock and delete accounts; browse and manage all projects.

## Demo

[![ProjeX demo video](https://img.youtube.com/vi/Mgxe2xvNqt8/hqdefault.jpg)](https://youtu.be/Mgxe2xvNqt8)

## Database

The PostgreSQL schema is in BCNF and enforces most business rules in the database itself:

- **Triggers** for rules such as "administrators cannot be blocked", "users can only be assigned tasks in projects they belong to", and automatic coordinator hand-over (or archiving) when a coordinator leaves a project.
- **Full-text search** over projects and tasks, with weighted `tsvector` columns kept up to date by triggers.
- **Transactions** with explicit isolation levels for operations that must stay consistent, such as reordering tasks and deleting accounts.
- **Indexes** chosen from an estimate of the expected workload.

## Tech stack

Laravel (PHP) · PostgreSQL · Pusher · Chart.js · Docker

## Documentation

The full project documentation is in the [wiki](../../wiki):

- [ER: Requirements Specification](../../wiki/er)
- [EBD: Database Specification](../../wiki/ebd)
- [EAP: Architecture Specification and Prototype](../../wiki/eap)
- [PA: Product and Presentation](../../wiki/pa)

## Running locally

```bash
composer install
cp .env.example .env
docker compose up -d      # starts PostgreSQL
php artisan db:seed       # creates the schema and the demo data
php artisan serve
```

Then open `http://localhost:8000`.

### Demo accounts

| Role | Username | Password |
|---|---|---|
| Administrator / Project coordinator | `admin_alice` | `hashed_password_1` |
| Project member | `pedro_oliveira` | `hashed_password_5` |

## Team

- Adriana Almeida
- Bruno Aguiar
- Marta Silva
- Pedro Gonçalo Oliveira
