# Prompt de Redesign UX/UI — Application Mobile UNIVO

## 1. Rôle et Contexte
Agis en tant que **Senior Product Designer (UX/UI) spécialisé dans les applications mobiles FinTech et communautaires**. 

Ta mission est d'améliorer et de simplifier l'interface graphique actuelle de l'application mobile **UNIVO** (développée sous React Native / Expo) afin de la rendre **beaucoup plus intuitive, accessible et facile à utiliser d'une seule main**, notamment pour des utilisateurs peu familiarisés avec les outils numériques complexes (présidents, trésoriers, secrétaires et membres d'associations, tontines et mutuelles en Afrique francophone / Cameroun).

---

## 2. Diagnostic des points de friction actuels à corriger
En analysant les maquettes actuelles d'UNIVO, voici les problèmes d'ergonomie à résoudre impérativement :
1. **Incohérence de la barre de navigation inférieure (Tab Bar) :** Le menu du bas change d'un écran à l'autre (`Accueil / Associations / + / Activités / Profil` sur un écran vs `Accueil / Membres / Activités / Finances / Plus` sur un autre). Il faut une navigation fixe, prévisible et universelle.
2. **Surcharge cognitive sur l'écran d'accueil :** L'accueil affiche simultanément une carte financière, une grille de 6 modules et l'historique des transactions, créant une hésitation sur l'action prioritaire à effectuer.
3. **Système de cartes trop dense :** Trop d'encadrés imbriqués avec des fonds gris (`#E9EDF3`) sur fond clair (`#F1F3F6`), ce qui réduit le contraste visuel et fatigue l'œil.
4. **Accessibilité des actions clés :** L'ajout d'une cotisation, le pointage d'une présence ou le lancement de l'enregistrement IA d'une réunion demandent trop de clics.
5. **Lisibilité financière :** Les montants en **FCFA** (souvent longs, ex: `2 450 000 FCFA`) doivent être hiérarchisés typographiquement pour éviter toute erreur de lecture.

---

## 3. Directives de Design System (À respecter strictement)
Conserve l'identité visuelle officielle d'UNIVO tout en améliorant les contrastes et les espacements :
- **Couleur Principale :** Bleu UNIVO `#2563EB` (uniquement pour les actions principales, l'onglet actif et les éléments interactifs clés).
- **Mode Clair (Défaut) :** Fond principal `#F1F3F6` (Blanc fumé), cartes blanches pures `#FFFFFF` (pour créer un vrai contraste avec le fond au lieu du gris sur gris), bordures subtiles `#DCE3ED`.
- **Mode Sombre :** Fond principal `#111D35` (Bleu nuit), surfaces de cartes `#263650` (Bleu ardoise), accents `#3B82F6`.
- **Couleurs Sémantiques (Statuts & Finances) :** 
  - Recettes / Actif / Payé : `#22C55E` (Vert)
  - Alertes / Retards / En attente : `#F59E0B` (Orange)
  - Dépenses / Dettes / Inactif : `#EF4444` (Rouge)
- **Typographie :** Police **Inter**. Utiliser des chiffres tabulaires (`tabular-nums`) pour tous les montants en FCFA. Tailles minimales : `16px` pour le texte courant, `14px` pour les libellés secondaires (ne jamais descendre sous `12px`).

---

## 4. Architecture UX & Refonte des Écrans Clés

### A. Navigation Principale (Bottom Tab Bar fixe sur tous les écrans)
Remplace la navigation actuelle par **4 onglets fixes + 1 bouton d'action rapide contextuel** :
1. **Accueil** (Vue d'ensemble et raccourcis)
2. **Séances** (Calendrier, présences et Résumés IA)
3. **[Bouton Central `+`]** (Menu rapide : *Encaisser une cotisation*, *Noter une dépense*, *Démarrer une réunion IA*, *Ajouter un membre*)
4. **Finances** (Caisses, cotisations, tontines et dettes)
5. **Menu / Plus** (Membres, Documents, Prêts, Paramètres)
*Note : Le changement d'association (Multi-associations) doit se faire via un sélecteur déroulant bien visible tout en haut de l'écran d'accueil, et non dans un onglet séparé.*

### B. Écran d'Accueil (Simplifié et orienté action)
- **En-tête :** Sélecteur d'association actif (`Association Jeunesse Unie ▾`) + icône de notifications avec badge + indicateur discret d'état de synchronisation (En ligne / Hors-ligne).
- **Carte Hero (Solde & Situation) :** Fond Bleu UNIVO `#2563EB`, affichage clair du solde total en grand format, avec un bouton œil pour masquer/afficher le montant en public, et **2 boutons d'action directe intégrés** : `+ Cotisation` et `- Dépense`.
- **Carte "Prochaine action / Urgence" :** Un bandeau contextuel intelligent (ex: *"Assemblée Générale demain à 10h00"* ou *"3 membres en retard de cotisation"*).
- **Accès rapides (Grille 2x2 épurée) :** Uniquement les 4 modules les plus utilisés avec de grandes zones tactiles (minimum `48x48px`) : **Membres**, **Tontines**, **Prêts & Aides**, **Documents**.
- **Activités récentes :** Limité aux 3 dernières opérations avec code couleur clair (flèche verte montante pour entrée, flèche rouge descendante pour sortie).

### C. Écran Finances & Tontines (Clarté maximale)
- Remplacer les onglets textuels petits par des **Segmented Controls (pilules)** larges : `Caisses` | `Tontines` | `Dettes`.
- **Vue Tontine :** Afficher une jauge circulaire très lisible pour l'avancement du cycle (`8 / 12 cotisations`), mettre en évidence le **Bénéficiaire du tour actuel** avec sa photo, son statut de paiement, et un bouton direct *"Valider le versement"*.
- **Filtres simples :** Permettre de filtrer les transactions en un clic (`Tout`, `Entrées`, `Sorties`, `Impayés`).

### D. Écran Réunion & Résumé IA (Workflow guidé en 3 étapes)
- Simplifier l'interface de compte-rendu IA pour rassurer l'utilisateur :
  - **Avant/Pendant la réunion :** Un gros bouton micro central *"Enregistrer la séance"* ou *"Dicter les notes"* avec un chronomètre visible.
  - **Après la réunion (Résultat IA) :** Présenter le résumé sous forme de cartes accordéons faciles à scanner : **1. L'essentiel (Résumé)**, **2. Décisions validées**, **3. Qui fait quoi (Tâches & Responsables)**.
  - **Action finale :** Un bouton flottant en bas d'écran *"Partager sur WhatsApp (PDF)"* (usage essentiel au Cameroun et en Afrique francophone).

### E. Annuaire des Membres (Recherche ultra-rapide)
- Barre de recherche fixe en haut + filtres par statut en pilules (`Tous`, `À jour`, `En retard`, `Bureau`).
- Sur chaque ligne de membre : Photo, Nom, Rôle, **pastille de statut financier** (ex: badge vert *"À jour"* ou rouge *"Doit 10 000 FCFA"*), et bouton d'appel ou message WhatsApp direct à droite.

---

## 5. Règles d'Ergonomie Mobile (Contraintes strictes)
- **Ergonomie à une main (Thumb Zone) :** Toutes les actions principales et boutons de validation doivent être positionnés dans le tiers inférieur de l'écran.
- **Espacement généreux :** Utiliser une grille de `8px` (`16px` de marges latérales, `12px` à `16px` entre les cartes) pour éviter les clics accidentels.
- **Feedback visuel immédiat :** Chaque formulaire doit comporter au maximum 3 à 4 champs par écran, avec des libellés explicites au-dessus des champs et des messages de confirmation clairs.
- **Mode Hors-ligne rassurant :** Prévoir un bandeau discret en cas de perte de connexion indiquant *"Mode hors-ligne : vos saisies sont sauvegardées sur le téléphone"*.

---

## 6. Livrables attendus
Génère la proposition de refonte en détaillant :
1. **La nouvelle arborescence de navigation** (justifiant la simplification).
2. **La description visuelle détaillée écran par écran** (Accueil, Finances, Tontines, Réunion IA, Membres) en mode Clair et Sombre.
3. **Les micro-interactions et états vides** (ex: que voit un utilisateur lorsqu'il crée une nouvelle association sans données).