## Entity Relationship Diagram

```
┌─────────────────────────────────────────────────────────────────────────┐
│                           DATABASE SCHEMA                                │
└─────────────────────────────────────────────────────────────────────────┘

┌──────────────────────────┐
│         USERS            │
├──────────────────────────┤
│ PK  id                   │
│     name                 │
│ UQ  email                │
│     password             │
│     role (enum)          │
│     is_active (boolean)  │
│     remember_token       │
│     created_at           │
│     updated_at           │
│     deleted_at (soft)    │
└──────────────────────────┘
           │
           │ 1
           │
           │ has many
           │
           │ *
           ▼
┌──────────────────────────┐
│     BOOK_RENTALS         │
├──────────────────────────┤
│ PK  id                   │
│ FK  user_id              │───────┐
│ FK  book_id              │       │
│     rented_at            │       │
│     due_date             │       │
│     returned_at          │       │
│     extensions_count     │       │
│     status (enum)        │       │
│     created_at           │       │
│     updated_at           │       │
└──────────────────────────┘       │
                                   │
                                   │ *
                                   │
                                   │ belongs to
                                   │
                                   │ 1
                                   ▼
                         ┌──────────────────────────┐
                         │         BOOKS            │
                         ├──────────────────────────┤
                         │ PK  id                   │
                         │ UQ  isbn                 │
                         │     title                │
                         │     author               │
                         │     genre                │
                         │     description          │
                         │     published_year       │
                         │     total_copies         │
                         │     available_copies     │
                         │     created_at           │
                         │     updated_at           │
                         │     deleted_at (soft)    │
                         └──────────────────────────┘
