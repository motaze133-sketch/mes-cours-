# PROMPT SYSTÈME & UI/UX — CONCEPTION COMPLÈTE DE L'APPLICATION MOBILE UNIVO

Agis en tant que **Lead Product Designer (UI/UX)** et **Architecte Mobile React Native / Expo**. Ta mission est de concevoir l'interface utilisateur complète, cohérente et commercialisable de **UNIVO**, une application mobile (Android & iOS) de gestion associative, de tontines et de mutuelles adaptée au contexte camerounais et africain francophone.

Ne te limite pas à quelques écrans esthétiques : conçois des parcours utilisateurs complets, réalistes et adaptés aux 4 rôles clés (**Président**, **Trésorier**, **Secrétaire**, **Membre**) ainsi qu'au contexte multi-associations.

---

## 1. IDENTITÉ VISUELLE, DESIGN SYSTEM & LIQUID GLASS

- **Typographie :** `Inter` exclusivement (`32px` Bold Titre, `24px` SemiBold Sous-titre, `18px` Medium Section, `16px` Regular Corps, `14px` Secondaire, `12px` Légende). Utiliser `font-variant-numeric: tabular-nums` pour tous les montants en **FCFA**.
- **Palette officielle :**
  - **Mode Clair :** Fond principal Blanc fumé (`#F1F3F6`), Surfaces secondaires/cartes Gris nuage (`#E9EDF3`) ou Blanc pur (`#FFFFFF`), Bordures (`#DCE3ED`), Texte principal Bleu nuit (`#111D35`), Couleur primaire Bleu UNIVO (`#2563EB`).
  - **Mode Sombre :** Fond principal Bleu nuit (`#111D35`), Surfaces sombres Bleu ardoise (`#263650` / `#1B2942`), Couleur primaire (`#3B82F6`).
  - **Sémantique :** Succès (`#22C55E`), Alerte (`#F59E0B`), Erreur (`#EF4444`), Info (`#3B82F6`).
- **Langage visuel Liquid Glass :**
  - Appliquer des surfaces translucides dépolies (`backdrop-filter: blur(22px) saturate(160%)`, liseré lumineux `1px`) sur les éléments flottants :
    - **Barre de navigation inférieure en capsule flottante** (`border-radius: 30px`, hauteur `68px`, marges latérales `14px`, inspirée de Telegram Liquid Glass).
    - **En-tête supérieur collant** avec sélecteur d'association active en pilule de verre.
    - **Cartes Hero de solde principal**, anneaux de progression des tontines, résumé IA et modales/bottom sheets.
  - Garder les listes denses (annuaire des membres, historiques de transactions FCFA) sur des surfaces nettes et très lisibles derrière les panneaux flottants.
- **Navigation mobile principale (5 onglets uniformes sans bouton central encombrant) :**
  1. **Accueil** (Tableau de bord adapté au rôle actif)
  2. **Associations** (Sélecteur multi-associations, membres, rôles, espace familial)
  3. **Séances** (Calendrier, réunions, présences, comptes rendus IA)
  4. **Finances** (Caisses, cotisations, recettes/dépenses, tontines, prêts, solidarité)
  5. **Profil** (Compte, sécurité, documents/archives, notifications, paramètres, mode hors-ligne)
  - *Action rapide :* Bouton d'action flottant circulaire (`+` en `#2563EB`) positionné en bas à droite juste au-dessus de la capsule de navigation sur les écrans pertinents.

---

## 2. ARCHITECTURE FONCTIONNELLE & PARCOURS À CONCEVOIR (17 MODULES — 133 ÉCRANS)

Conçois les interfaces par lots fonctionnels en respectant scrupuleusement chaque cas d'utilisation :

### LOT 1 — Fondations & Tableau de bord
1. **Authentification & Compte (8 écrans) :** Écran de bienvenue, inscription (nom, prénom, e-mail, téléphone, mot de passe, CGU), vérification OTP (SMS/e-mail), confirmation, connexion, mot de passe oublié, réinitialisation, sécurité du compte (sessions actives, biométrie/2FA) et profil utilisateur (langue, associations liées, historique).
2. **Tableau de bord dynamique selon le rôle (5 écrans) :**
   - *Vue Président :* Vue globale (effectif, solde global FCFA, taux de participation, alertes, votes en cours).
   - *Vue Trésorier :* Soldes par caisse, recettes vs dépenses du mois, cotisations collectées vs impayés, validation des opérations.
   - *Vue Secrétaire :* Prochaine réunion, ordre du jour, taux de présence, comptes rendus IA à valider.
   - *Vue Membre :* Situation personnelle (cotisations à jour/en retard, prochaine échéance tontine, prêts en cours, prochaines activités).
   - *État vide :* Écran d'accueil guidé lorsqu'aucune association n'est encore créée ou rejointe.
3. **Gestion des Associations (6 écrans) :** Liste et sélecteur rapide d'association active (Culturelle, Religieuse, Sportive, Professionnelle, Tontine, Mutuelle, Familiale, Communautaire), création en étapes (nom, logo, type, siège, règles, cotisations, fréquence réunions), configuration initiale, fiche détaillée, édition et règlement intérieur.

### LOT 2 — Administration & Réunions
4. **Gestion des Membres (8 écrans) :** Annuaire avec recherche et filtres (Tous, Bureau, Actifs, Suspendus, Impayés), ajout manuel, invitation par lien ou code QR/alphanumérique, profil détaillé complet (infos, rôle, historique cotisations, présences, pénalités, prêts, aides, documents), édition, gestion des statuts (suspension, démission, exclusion, archivage) et export.
5. **Gestion des Réunions (8 écrans) :** Liste (à venir / passées), vue calendrier, planification (type : AG, ordinaire, extraordinaire, bureau, famille, tontine ; date, lieu, ordre du jour, rappels), fiche détaillée, feuille de présence numérique interactive (Présent, Absent, Absent justifié, Retard avec heure d'arrivée et calcul automatique de l'amende selon le règlement) et historique.

### LOT 3 — Finances, Tontines, Prêts & Solidarité
6. **Gestion Financière (12 écrans) :** Tableau de bord financier, gestion multi-caisses (Principale, Solidarité, Pénalités, Événements, Projets), détails d'une caisse, journal des transactions immuable et traçable, formulaires d'enregistrement recette/dépense avec justificatif photo, gestion des cotisations (ordinaires/exceptionnelles), suivi des impayés avec relance, reçu de paiement officiel téléchargeable, bilans et export PDF/Excel.
7. **Gestion des Tontines (12 écrans) :** Tableau de bord tontine, liste et création (montant, fréquence, parts entières et demi-parts, durée du cycle), gestion des participants et parts, calendrier des cotisations, enregistrement des versements, ordre des bénéficiaires, module interactif de tirage au sort, confirmation de distribution et historique des cycles.
8. **Prêts et Remboursements (8 écrans) :** Liste des prêts, formulaire de demande (montant FCFA, motif, durée, simulation intérêts/conditions), vue d'instruction et validation/modification/refus par le bureau, fiche contrat, échéancier de remboursement, enregistrement d'un remboursement et suivi des retards.
9. **Solidarité & Aides Sociales (8 écrans) :** Tableau de bord entraide, demandes d'aide (maladie, décès, mariage, naissance, sinistre) avec justificatifs, validation bureau, espace de collecte participative avec jauge de progression, liste des contributions et historique des aides versées.

### LOT 4 — Intelligence Artificielle, Gouvernance & Famille
10. **Comptes Rendus Intelligents avec IA (12 écrans) :** Sélecteur de méthode (1. Saisie manuelle structurée, 2. Dictée vocale en direct, 3. Enregistrement audio complet avec consentement, pause/reprise et chronomètre), écran de transcription éditable, animation de génération IA, prévisualisation structurée (Résumé, Sujets, Interventions, Décisions, Actions, Responsables, Échéances, Points reportés), éditeur de correction, validation officielle (distinction claire entre brouillon IA et Procès-Verbal approuvé), aperçu PDF avec logo de l'association, partage direct WhatsApp/E-mail et archives.
11. **Espace Familial & Événements (8 écrans) :** Tableau de bord familial, annuaire et arbre familial optionnel, calendrier des cérémonies, création d'événement, suivi des contributions familiales et archives.
12. **Votes, Élections & Décisions (7 écrans) :** Liste des scrutins, création (élection bureau, validation budget/projet, quorum, anonymat, éligibilité), interface de vote sécurisée, confirmation, résultats graphiques en temps réel et registre des décisions.

### LOT 5 — Communication, Archives, Permissions & Mode Hors-Ligne
13. **Communication & Notifications (6 écrans) :** Centre de notifications groupées, création d'annonce, fil d'annonces, détails et paramétrage des canaux (Push, E-mail, SMS, WhatsApp).
14. **Documents & Archives (6 écrans) :** Bibliothèque classée par dossiers (Statuts, Règlement, PV, Comptes rendus, Rapports financiers, Reçus, Contrats), importation, prévisualisation intégrée, recherche/filtres et droits d'accès.
15. **Rôles & Permissions (5 écrans) :** Liste des membres du bureau (Président, Vice-président, Secrétaire général, Trésorier, Censeur, Membre), attribution et matrice granulaire des permissions.
16. **Paramètres & Préférences (8 écrans) :** Paramètres généraux, profil, thème (Clair / Sombre / Système), langue (FR/EN), notifications, sécurité, règles de l'association et journaux d'audit.
17. **Mode Hors-Ligne & Synchronisation (6 écrans transversaux) :** Bandeau discret d'état hors-ligne, consultation locale (SQLite), marquage visuel clair **"En attente de synchronisation (Provisoire)"** sur les présences et opérations financières saisies hors connexion, file d'attente de synchronisation, résolution guidée des conflits et confirmation de synchronisation réussie.

---

## 3. RÈGLES D'EXÉCUTION UX OBLIGATOIRES

- **Multi-états systématiques :** Pour chaque parcours clé (ex. paiement d'une cotisation : *Liste → Détails → Formulaire → Confirmation → Succès → Reçu PDF*), concevoir l'état nominal, l'état vide illustré, l'état de chargement (skeleton), l'état d'erreur, l'état hors-ligne et l'état d'accès restreint selon le rôle.
- **Ergonomie mobile native :** Utilisation confortable à une main, zones tactiles minimales de `44x44px`, respect des *Safe Areas* iOS/Android, formulaires découpés en étapes claires, zéro tableau complexe illisible sur mobile (privilégier les cartes structurées avec hiérarchie typographique claire).
- **Priorisation MVP :** Générer en priorité les écrans du cœur MVP (*Inscription, Connexion, Création d'association, Tableaux de bord par rôle, Annuaire membres, Réunions & Présences, Caisses & Cotisations, Comptes rendus IA et Paramètres*), puis décliner les modules avancés (*Tontines, Prêts, Solidarité, Votes, Famille, Hors-ligne*) avec strictement les mêmes composants du Design System.