# Structure

```text
.  # Narsil PIM root
├── database/  # PostgreSQL schema and table definitions
│   └── migrations/  # Collection and revision migrations
├── docs/  # Setup, content, and contributor documentation
├── lang/  # English, French, and German translations
├── resources/  # PIM-specific presentation
│   └── views/  # Entity editor and reference inputs
├── routes/  # Authenticated PIM routes
└── src/  # PHP source
    ├── Contracts/  # Action, form, request, and resource contracts
    ├── Database/  # Definition factories and validation seeders
    ├── Definitions/  # Base resource registrations
    ├── Http/  # Controllers, form data, and resources
    ├── Implementations/  # Actions, builders, menus, tables, and requests
    ├── Models/  # Tables, attributes, groups, identities, and revisions
    ├── Observers/  # Definition integrity and snapshot immutability
    ├── Policies/  # Structure and entity permissions
    ├── Providers/  # Migrations, routes, translations, and views
    ├── Services/  # Lifecycle, validation, queries, and public resolution
    ├── Traits/  # Shared field validation relationships
    ├── Validation/  # Reference validation rules
    └── View/  # PIM input components
```
