# Prompts de Redesign UX/UI — Application Mobile UNIVO

---

## PARTIE 1 : Prompt Google Stitch — Barre de Navigation (Style Telegram Messenger)

*Copiez-collez ce prompt directement dans **Google Stitch** pour uniformiser la barre de navigation inférieure (Tab Bar) et l'en-tête supérieur selon l'ergonomie minimaliste et fluide de Telegram Messenger :*

```text
Redesign both the bottom navigation bar and the top app header of the UNIVO mobile app to match the minimalist, clean, and native mobile aesthetic of Telegram Messenger, while strictly preserving UNIVO's official color palette and 5 main navigation sections.

### 1. Bottom Navigation Bar (Telegram-Style Tab Bar)
- **Remove the central floating '+' action button** from the bottom bar.
- Implement a flat, uniform 5-tab bottom navigation bar with equal width distribution:
  1. **Accueil** (Home icon)
  2. **Associations** (Group / Users icon)
  3. **Séances** (Calendar / Meeting icon)
  4. **Finances** (Wallet / Coins icon)
  5. **Profil** (User / Settings icon)
- **Top border:** Add a crisp, ultra-thin `1px` top separator line (`#DCE3ED` in light mode, `#263650` in dark mode) with no heavy drop shadows.
- **Background:** Solid opaque or subtle translucent frosted glass blur matching the surface (`#FFFFFF` / `rgba(255,255,255,0.92)` in light mode, `#111D35` / `rgba(17,29,53,0.92)` in dark mode).
- **Iconography:** Use clean, slightly rounded outline icons (`24px`, stroke width `1.75px`) for inactive tabs, switching to solid filled icons for the active tab.
- **Typography:** Place compact, single-line labels directly beneath each icon using `Inter` font (`11px`, Medium weight, tight letter-spacing).
- **Active State:** Highlight both the active icon and label in UNIVO Primary Blue (`#2563EB` in light mode, `#3B82F6` in dark mode), without pill backgrounds or bulky indicators.
- **Inactive State:** Use muted slate gray (`#64748B` in light mode, `#94A3B8` in dark mode).
- **Notification Badges:** Support small, rounded pill badges in UNIVO Primary Blue (`#2563EB`) or Alert Red (`#EF4444`) with white bold text (`10px`) anchored to the top-right of the icon (e.g., unread meetings or pending contributions).
- **Safe Area:** Include proper bottom padding for modern iOS/Android gesture navigation bars.

### 2. Quick Action Relocation (Telegram FAB)
- Move the primary "+" creation action (New contribution, New meeting, New transaction) out of the bottom bar and place it as a clean circular Floating Action Button (FAB, `56x56px`) in `#2563EB` with a subtle shadow, positioned in the bottom-right corner (`16px` above the bottom navigation bar), just like Telegram's "New Message" pencil button.

### 3. Top App Header (Telegram-Style Minimalist Bar)
- Keep the top header flat (`56px` height) with a thin `1px` bottom border (`#DCE3ED` / `#263650`).
- **Left/Center:** Display the active association switcher (`Association Jeunesse Unie ▾`) with a small circular avatar (`32px`) and clean bold title (`17px` Inter SemiBold), allowing quick switching between associations.
- **Right:** Place clean, uncluttered action icons (`22px`): a Search icon and a Notification bell icon with an unread counter badge.
```

---

## PARTIE 2 : Prompt Complet de Refonte UX/UI (Écrans & Ergonomie)

### 1. Rôle et Contexte

Agis en tant que **Senior Product Designer (UX/UI) spécialisé dans les applications mobiles FinTech et communautaires**.

Ta mission est d'améliorer et de simplifier l'interface graphique actuelle de l'application mobile **UNIVO** (développée sous React Native / Expo) afin de la rendre **beaucoup plus intuitive, accessible et facile à utiliser d'une seule main**, notamment pour des utilisateurs peu familiarisés avec les outils numériques complexes (présidents, trésoriers, secrétaires et membres d'associations, tontines et mutuelles en Afrique francophone / Cameroun).

### 2. Diagnostic des points de friction actuels à corriger

En analysant les maquettes actuelles d'UNIVO, voici les problèmes d'ergonomie à résoudre impérativement :

1. **Incohérence de la barre de navigation inférieure (Tab Bar) :** Le menu du bas change d'un écran à l'autre (`Accueil / Associations / + / Activités / Profil` sur un écran vs `Accueil / Membres / Activités / Finances / Plus` sur un autre). Il faut adopter la barre fixe à 5 onglets façon Telegram définie en Partie 1.
2. **Surcharge cognitive sur l'écran d'accueil :** L'accueil affiche simultanément une carte financière, une grille de 6 modules et l'historique des transactions, créant une hésitation sur l'action prioritaire à effectuer.
3. **Système de cartes trop dense :** Trop d'encadrés imbriqués avec des fonds gris (`#E9EDF3`) sur fond clair (`#F1F3F6`), ce qui réduit le contraste visuel et fatigue l'œil.
4. **Accessibilité des actions clés :** L'ajout d'une cotisation, le pointage d'une présence ou le lancement de l'enregistrement IA d'une réunion demandent trop de clics.
5. **Lisibilité financière :** Les montants en **FCFA** (souvent longs, ex: `2 450 000 FCFA`) doivent être hiérarchisés typographiquement pour éviter toute erreur de lecture.

### 3. Directives de Design System (À respecter strictement)

Conserve l'identité visuelle officielle d'UNIVO tout en améliorant les contrastes et les espacements :

* **Couleur Principale :** Bleu UNIVO `#2563EB` (uniquement pour les actions principales, l'onglet actif et les éléments interactifs clés).
* **Mode Clair (Défaut) :** Fond principal `#F1F3F6` (Blanc fumé), cartes blanches pures `#FFFFFF` (pour créer un vrai contraste avec le fond au lieu du gris sur gris), bordures subtiles `#DCE3ED`.
* **Mode Sombre :** Fond principal `#111D35` (Bleu nuit), surfaces de cartes `#263650` (Bleu ardoise), accents `#3B82F6`.
* **Couleurs Sémantiques (Statuts & Finances) :**
  * Recettes / Actif / Payé : `#22C55E` (Vert)
  * Alertes / Retards / En attente : `#F59E0B` (Orange)
  * Dépenses / Dettes / Inactif : `#EF4444` (Rouge)
* **Typographie :** Police **Inter**. Utiliser des chiffres tabulaires (`tabular-nums`) pour tous les montants en FCFA. Tailles minimales : `16px` pour le texte courant, `14px` pour les libellés secondaires (ne jamais descendre sous `12px`).

### 4. Refonte des Écrans Clés

#### A. Écran d'Accueil (Simplifié et orienté action)
* **Carte Hero (Solde & Situation) :** Fond Bleu UNIVO `#2563EB`, affichage clair du solde total en grand format, avec un bouton œil pour masquer/afficher le montant en public, et **2 boutons d'action directe intégrés** : `+ Cotisation` et `- Dépense`.
* **Carte "Prochaine action / Urgence" :** Un bandeau contextuel intelligent (ex: *"Assemblée Générale demain à 10h00"* ou *"3 membres en retard de cotisation"*).
* **Accès rapides (Grille 2x2 épurée) :** Uniquement les 4 modules les plus utilisés avec de grandes zones tactiles (minimum `48x48px`) : **Membres**, **Tontines**, **Prêts & Aides**, **Documents**.
* **Activités récentes :** Limité aux 3 dernières opérations avec code couleur clair (flèche verte montante pour entrée, flèche rouge descendante pour sortie).

#### B. Écran Finances & Tontines (Clarté maximale)
* Remplacer les onglets textuels petits par des **Segmented Controls (pilules)** larges : `Caisses` | `Tontines` | `Dettes`.
* **Vue Tontine :** Afficher une jauge circulaire très lisible pour l'avancement du cycle (`8 / 12 cotisations`), mettre en évidence le **Bénéficiaire du tour actuel** avec sa photo, son statut de paiement, et un bouton direct *"Valider le versement"*.
* **Filtres simples :** Permettre de filtrer les transactions en un clic (`Tout`, `Entrées`, `Sorties`, `Impayés`).

#### C. Écran Réunion & Résumé IA (Workflow guidé en 3 étapes)
* **Avant/Pendant la réunion :** Un gros bouton micro central *"Enregistrer la séance"* ou *"Dicter les notes"* avec un chronomètre visible.
* **Après la réunion (Résultat IA) :** Présenter le résumé sous forme de cartes accordéons faciles à scanner : **1. L'essentiel (Résumé)**, **2. Décisions validées**, **3. Qui fait quoi (Tâches & Responsables)**.
* **Action finale :** Un bouton flottant en bas d'écran *"Partager sur WhatsApp (PDF)"* (usage essentiel au Cameroun et en Afrique francophone).

#### D. Annuaire des Membres (Recherche ultra-rapide)
* Barre de recherche fixe en haut + filtres par statut en pilules (`Tous`, `À jour`, `En retard`, `Bureau`).
* Sur chaque ligne de membre : Photo, Nom, Rôle, **pastille de statut financier** (ex: badge vert *"À jour"* ou rouge *"Doit 10 000 FCFA"*), et bouton d'appel ou message WhatsApp direct à droite.

### 5. Règles d'Ergonomie Mobile (Contraintes strictes)

* **Ergonomie à une main (Thumb Zone) :** Toutes les actions principales et boutons de validation doivent être positionnés dans le tiers inférieur de l'écran.
* **Espacement généreux :** Utiliser une grille de `8px` (`16px` de marges latérales, `12px` à `16px` entre les cartes) pour éviter les clics accidentels.
* **Mode Hors-ligne rassurant :** Prévoir un bandeau discret en cas de perte de connexion indiquant *"Mode hors-ligne : vos saisies sont sauvegardées sur le téléphone"*.