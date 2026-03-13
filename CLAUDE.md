# PME Content Generator — Contexte Projet

## Vision
SaaS de génération de posts réseaux sociaux (Instagram, Facebook, Google My Business) pour PME locales françaises. L'utilisateur crée son profil entreprise, et génère en 1 clic des posts prêts à publier avec visuels.

## Objectif business
- Revenu passif via abonnement mensuel
- Cible : PME locales (restaurants, coiffeurs, artisans...)
- Marché français

## Modèle de prix
| Plan | Prix | Limite |
|---|---|---|
| Gratuit | 0€ | 5 générations/mois |
| Starter | 9€/mois | 50 générations/mois |
| Pro | 19€/mois | Illimité + calendrier éditorial |

---

## Stack technique

### Backend
- **PHP 8.3** (dans Docker)
- **Symfony 7**
- **API Platform 4** (API REST + Swagger auto)
- **Doctrine ORM** + **PostgreSQL 16**
- **LexikJWT** (authentification par token JWT)
- **NelmioCors** (pour le frontend Vue)
- **OpenAI API** (gpt-4o-mini) pour la génération de texte
- **Pexels API** pour les suggestions de photos (à venir)

### Frontend (à venir — Mois 2)
- **Vue.js 3** + **Inertia.js** (connecté à Symfony sans API séparée)
- **Tailwind CSS**

### Infrastructure
- **Docker** (PHP-FPM + Nginx + PostgreSQL)
- Hébergement cible : Railway ou Render
- Stockage médias : Cloudflare R2 (à venir)

---

## Environnement de développement

### Docker — services
- `php` : PHP 8.3-FPM + Composer + Node.js 20
- `nginx` : reverse proxy sur port **8080**
- `postgres` : PostgreSQL 16, base `pme_app`, user `pme`, password `pme`
- `mailpit` : interface mail de dev sur port **8025**

### Commandes utiles
```bash
# Entrer dans le container PHP
docker compose exec php bash

# Commandes Symfony
docker compose exec php php bin/console cache:clear
docker compose exec php php bin/console doctrine:migrations:migrate
docker compose exec php php bin/console make:migration

# Composer
docker compose exec php composer require xxx
```

### Variables d'environnement (.env)
```
DATABASE_URL="postgresql://pme:pme@postgres:5432/pme_app?serverVersion=16&charset=utf8"
JWT_SECRET_KEY=%kernel.project_dir%/config/jwt/private.pem
JWT_PUBLIC_KEY=%kernel.project_dir%/config/jwt/public.pem
JWT_PASSPHRASE=change_me_in_prod
OPENAI_API_KEY=sk-...
PEXELS_API_KEY=... (à venir)
```

### Fix connu — doctrine.yaml
Doctrine ne détecte pas automatiquement la version PostgreSQL, il faut forcer dans `config/packages/doctrine.yaml` :
```yaml
doctrine:
    dbal:
        url: '%env(DATABASE_URL)%'
        server_version: '16'
```

---

## Structure du projet

```
src/
├── Command/
│   └── CreateUserCommand.php       # Crée un user de test en CLI
├── Controller/
│   └── PostGeneratorController.php # POST /api/generate/post
├── Entity/
│   ├── User.php
│   ├── BusinessProfile.php
│   └── GeneratedPost.php
├── Repository/
│   ├── UserRepository.php
│   ├── BusinessProfileRepository.php
│   └── GeneratedPostRepository.php
└── Service/
    └── OpenAIService.php           # Appel API OpenAI
```

---

## Entités

### User
- `id`, `email` (unique), `password`, `roles[]`
- Relation OneToOne → `BusinessProfile`

### BusinessProfile
- `id`, `businessName`, `sector`, `tone`, `description`
- `sector` : restaurant, coiffeur, artisan, etc.
- `tone` : pro | sympa | dynamique
- Relation OneToOne → `User`
- Relation OneToMany → `GeneratedPost`

### GeneratedPost
- `id`, `content`, `hashtags[]`, `platform`, `imageUrl`, `createdAt`
- `platform` : instagram | facebook | google
- Relation ManyToOne → `BusinessProfile`

---

## Authentification

- JWT via LexikJWT
- Login : `POST /api/auth/login` avec `{"username": "...", "password": "..."}`
- Retourne un token JWT à passer en header : `Authorization: Bearer <token>`
- Token valide 1h (3600s)
- Tous les endpoints `/api` sont protégés sauf `/api/auth/login` et `/api/docs`

---

## Génération de posts (OpenAI)

### Endpoint
`POST /api/generate/post`
Header : `Authorization: Bearer <token>`
Body : `{"platform": "instagram"}` (ou "facebook" / "google")

### Fonctionnement
1. Récupère le `BusinessProfile` de l'utilisateur connecté
2. Envoie un prompt à `gpt-4o-mini`
3. Reçoit 3 variantes de posts en JSON
4. Sauvegarde les posts en base
5. Retourne les 3 variantes

### Réponse exemple
```json
{
  "posts": [
    {
      "content": "texte du post...",
      "hashtags": ["#restaurant", "#Lyon", "..."]
    }
  ]
}
```

---

## Gestion des visuels (décision prise)

Pour le MVP, combinaison de deux approches :
1. **Upload par l'utilisateur** : il uploade sa propre photo (son vrai plat, son salon...)
2. **Suggestions Pexels** : si pas de photo, on propose 3 photos via l'API Pexels

L'option **génération IA (DALL-E)** est réservée pour une fonctionnalité premium future.

---

## Roadmap MVP (3 mois)

### Mois 1 — Le cœur ✅ En cours
- [x] Setup Docker + Symfony + API Platform
- [x] Entités + migrations
- [x] Authentification JWT
- [x] Génération de posts via OpenAI
- [ ] Upload de photos
- [ ] Suggestions photos via Pexels

### Mois 2 — La valeur
- [ ] Calendrier éditorial simple
- [ ] Historique des contenus générés
- [ ] Intégration Stripe (plans gratuit/starter/pro)
- [ ] Frontend Vue.js + Inertia.js

### Mois 3 — Le polish
- [ ] Dashboard avec statistiques
- [ ] Templates par secteur
- [ ] Page marketing + SEO
- [ ] Endpoint inscription utilisateur

---

## Stratégie d'acquisition

1. Groupes Facebook de commerçants et entrepreneurs locaux
2. Démarchage direct de PME locales à Montpellier (test gratuit contre feedback)
3. SEO via blog ("comment faire des posts Instagram pour un restaurant")
4. Product Hunt au lancement
