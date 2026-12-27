# Checklist de test — MediCare+ × DanpheEMR

**Objectif** : rejouer systématiquement les scénarios critiques avant mise en production.
Cocher `[x]` au fur et à mesure, noter les anomalies dans la colonne Observations.

---

## 1. Authentification

- [ ] Ouvrir les DevTools (onglet Network) avant de cliquer sur "Se Connecter"
- [ ] Vérifier que la requête `POST /api/Security/Login` part bien vers `http://localhost:51422`
- [ ] Vérifier le code de réponse (200, 401, 404, erreur CORS ?)
- [ ] Si erreur CORS : vérifier la présence du header `Access-Control-Allow-Origin` dans la réponse au preflight `OPTIONS`
- [ ] Vérifier dans l'onglet Application/Storage que le JWT est bien écrit dans `localStorage` après connexion
- [ ] Ajouter un `console.log` temporaire dans `AuthContext.jsx` pour tracer l'ordre : `setToken()` → `isAuthenticated` mis à jour → `navigate()`
- [ ] Tester avec le backend ASP.NET Core **arrêté** : le fallback démo (`admin`/`pass123`) s'active-t-il correctement ?
- [ ] Tester avec le backend **démarré** et des identifiants réels : la connexion aboutit-elle ?
- [ ] Vérifier qu'il n'existe qu'un seul `<AuthProvider>` monté dans l'arbre React (pas de doublon)
- [ ] Rafraîchir la page (F5) une fois connecté : reste-t-on authentifié ?
- [ ] Accéder directement à une URL protégée (ex. `/admin/billing`) sans être connecté : redirection correcte vers `/login` ?

**Observations :**


---

## 2. Graphiques "Patient Trends" et "Revenue Overview"

- [ ] Identifier le code source exact du composant (`AdminOverview.jsx`) : SVG fait main ou bibliothèque (Recharts, Chart.js) ?
- [ ] Si SVG fait main : chercher la présence de gestionnaires `onClick`/`onMouseEnter` dans le code — probable absence = fonctionnalité jamais implémentée, pas un bug
- [ ] Si bibliothèque de charting : inspecter le CSS pour un `pointer-events: none` ou un `z-index` masquant les éléments interactifs
- [ ] Vérifier qu'aucun élément parent (header fixe, overlay) ne se superpose au graphique
- [ ] Vérifier la source des données affichées : mock statique ou hook React Query (`usePatients`, `useBillingTransactions`) ?
- [ ] Clarifier avec la spec initiale : l'interactivité (tooltip, clic, zoom) était-elle réellement demandée ou juste supposée ?

**Observations :**


---

## 3. Intégration API réelle (React Query)

- [ ] Pour chaque hook de `useDanpheApi.js` (`usePatients`, `useEmployees`, `useAppointments`, `usePharmacy`, `useBeds`, `useBillingTransactions`, `useDepartments`) : confirmer qu'il retourne des données du backend et non un mock
- [ ] Tester le comportement en cas d'erreur 401/500 : message affiché ou écran vide ?
- [ ] Tester la pagination si applicable (ex. longue liste de patients)
- [ ] Tester un filtre ou une recherche sur au moins un module (patients, rendez-vous)
- [ ] Vérifier les états de chargement (`isLoading`) : spinner ou contenu vide pendant le fetch ?

**Observations :**


---

## 4. Session et sécurité

- [ ] Provoquer l'expiration du JWT (ou la simuler) : que se passe-t-il pendant une session active ?
- [ ] Vérifier la présence (ou l'absence) d'un mécanisme de refresh token
- [ ] Confirmer si le fallback démo (`admin`/`pass123`) reste actif dans un build de production (`npm run build` + `npm run preview`)
- [ ] Vérifier que `appsettings.Development.json` n'est pas versionné (`.gitignore`)
- [ ] Tester une déconnexion : le token est-il bien effacé du `localStorage` ? Redirection propre vers `/login` ?

**Observations :**


---

## 5. Navigation et état global

- [ ] Rafraîchissement de page sur chaque route protégée principale (dashboard, patients, facturation, pharmacie)
- [ ] Déconnexion automatique en cas de 401 en cours de session : redirection sans laisser de données en cache incohérentes ?
- [ ] Navigation entre plusieurs modules admin sans perte d'état (ex. filtre appliqué puis changement de page)

**Observations :**


---

## 6. UX des composants admin (16 composants)

- [ ] `AdminDashboard`, `AdminPatients`, `AdminDoctors`, `AdminAppointments`, `AdminPharmacy`, `AdminBilling`, `AdminDepartments`, `AdminStaff`, `AdminReports` : chargement/erreur gérés visuellement ?
- [ ] `AdminNotifications` : connecté à de vraies données ou placeholder statique ?
- [ ] `AdminSettings` : les modifications sont-elles persistées (API ou juste en mémoire) ?
- [ ] `AdminSupport` et `AdminAudit` : contenu réel ou données factices ?

**Observations :**


---

## 7. Build et environnement

- [ ] Créer le fichier `.env` avec `VITE_API_URL=http://votre-serveur-api:51422` et vérifier que `apiClient.js` l'utilise (pas d'URL codée en dur)
- [ ] Rebuild (`npm run build`) après ajout du `.env` et vérifier que l'URL est bien injectée
- [ ] Revoir la pertinence de `AllowCredentials()` dans la config CORS si l'auth reste basée sur header `Authorization` (pas de cookies)
- [ ] Générer une vraie clé JWT secrète (64 caractères aléatoires) stockée hors du dépôt (variable d'environnement CI/CD ou coffre-fort)

**Observations :**


---

## Synthèse des anomalies trouvées

| # | Zone | Description | Sévérité (Bloquant/Majeur/Mineur) |
|---|------|-------------|-------------------------------------|
| 1 | Authentification | Page de connexion ne redirige pas | Bloquant |
| 2 | Graphiques | Patient Trends / Revenue Overview non interactifs | Majeur |
| 3 |  |  |  |
