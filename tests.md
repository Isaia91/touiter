# API Touiter

Cette API permet de gérer des "touits".  

---

## Endpoints

###  Récupérer tous les touits
```bash
curl --location 'http://127.0.0.1:8000/api/touits' --header 'Content-Type: application/json'
```

**Réponse :**
```json
[
  {
    "id": 8,
    "contenu": "BF est vraiment mieux que BO",
    "author": "Isaia",
    "createdAt": "2025-08-29T05:11:51+00:00"
  },
  {
    "id": 5,
    "contenu": "Bf6 sera meilleur que BO7!",
    "author": "Vérité",
    "createdAt": "2025-08-29T04:29:16+00:00"
  },
  {
    "id": 6,
    "contenu": "Ceci est un touit",
    "author": "John Doe",
    "createdAt": "2025-08-29T04:29:16+00:00"
  },
  {
    "id": 7,
    "contenu": "Dua Lipa > Caca de Armas",
    "author": "Truth",
    "createdAt": "2025-08-29T04:29:16+00:00"
  }
]
```

---

### Récupérer un touit par ID
```bash
curl --location 'http://127.0.0.1:8000/api/touits/1' --header 'Content-Type: application/json'
```

**Réponse :**
```json
{
  "id": 1,
  "contenu": "Bf6 sera meilleur que BO7!",
  "author": "Vérité",
  "createdAt": "2025-08-29T03:21:38+00:00"
}
```

---

### Créer un touit (nécessite JWT)
```bash
curl --location 'http://127.0.0.1:8000/api/touits' --header 'Content-Type: application/json' --data '{
  "contenu": "BF est vraiment mieux que BO",
  "author": "Isaia"
}'
```

**Sans token → 401 Unauthorized :**
```json
{
  "code": 401,
  "message": "JWT Token not found"
}
```

**Avec token valide :**
```json
{
  "id": 8,
  "contenu": "BF est vraiment mieux que BO",
  "author": "Isaia",
  "createdAt": "2025-08-29T05:11:51+00:00"
}
```

---

### Supprimer un touit (nécessite JWT)
```bash
curl --location --request DELETE 'http://127.0.0.1:8000/api/touits/5' --header 'Authorization: Bearer <JWT_TOKEN>'
```

**Sans token → 401 Unauthorized :**
```json
{
  "code": 401,
  "message": "JWT Token not found"
}
```

---
---

### Modifier un touit (nécessite JWT)
```bash
curl --location --request DELETE 'http://127.0.0.1:8000/api/modif/touits/6' --header 'Authorization: Bearer <JWT_TOKEN>'
```

**Avec token → 200 Ok :**
```json
{
  "id": 6,
  "contenu": "Texte final",
  "author": "Isaia",
  "createdAt": "2025-08-29T04:29:16+00:00"
}
```
**Sans token → 401 NOK :**
```json
{
  "code": 401,
  "message": "JWT Token not found"
}
```

---

### Authentification (login)
```bash
curl --location 'http://127.0.0.1:8000/api/login_check' --header 'Content-Type: application/json' --data-raw '{
  "email":"admin@example.com",
  "password":"adminpass"
}'
```

**Réponse :**
```json
{
  "token": "<ACCESS_TOKEN>",
  "refresh_token": "<REFRESH_TOKEN>"
}
```

---

## Notes
- Tous les endpoints `POST`, `DELETE`, etc. nécessitent un **JWT valide**.
- Le token est fourni via l’endpoint `/api/login_check`.
- Le refresh token peut être utilisé pour régénérer un access token expiré.
