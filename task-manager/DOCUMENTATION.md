# Documentation Technique — Personne 1

## Comptes utilisateurs créés

| Email | Rôle | Mot de passe |
|---|---|---|
| admin@example.com | ROLE_ADMIN | root |
| manager@example.com | ROLE_MANAGER | root |
| user@example.com | ROLE_USER | root |

## Commandes SQL utilisées

```sql
UPDATE user SET password = '$2y$13$...' WHERE email = 'admin@example.com';
UPDATE user SET password = '$2y$13$...' WHERE email = 'manager@example.com';
UPDATE user SET password = '$2y$13$...' WHERE email = 'user@example.com';
```

## Logique AppAuthenticator

- Récupère l'email et le mot de passe depuis le formulaire
- Vérifie le token CSRF
- Redirige vers `app_dashboard` après connexion réussie
- Si une page était demandée avant le login, redirige vers cette page

## Validation endpoints (curl)

- `curl -u admin@example.com:root /api/users` → 200 OK
- `curl -u manager@example.com:root /api/projects` → 200 OK  
- `curl -u user@example.com:root /api/tasks` → 200 OK