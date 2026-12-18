# JOURNAL D'UTILISATION DE L'IA
## Projet : Gestion de cantine — PHP Flight MVC

**Membres du groupe :**
- RABARIJAONA Harena Arimalala
- NOHASOAVINA Anay Brown Joseph

**Outil utilisé :** ChatGPT (GPT-6)

---

## 1. Journal des prompts

### Entrée 1 : Création du jeton GitHub

- **Date :** 18/12/2026
- **Auteur :** Harena
- **Objectif :** Savoir où trouver le jeton GitHub.

**Prompt utilisé :**
> ou ca jeton

**Résumé de la réponse :**  
ChatGPT m'a montré où aller dans les paramètres de GitHub pour trouver les jetons personnels et comment en créer un nouveau.

**Comment j'ai utilisé la réponse :**  
J'ai suivi les étapes pour créer mon jeton afin de pouvoir me connecter depuis le terminal.

**Vérification :**  
J'ai réussi à m'authentifier sur GitHub.

---

### Entrée 2 : Utilisation du jeton dans le terminal

- **Date :** 18/12/2026
- **Auteur :** Harena
- **Objectif :** Savoir si je dois coller le jeton dans le terminal.

**Prompt utilisé :**
> est ce que je copie dans le terminal maintenant?

**Résumé de la réponse :**  
ChatGPT m'a expliqué que le jeton remplace le mot de passe GitHub quand le terminal demande le mot de passe.

**Comment j'ai utilisé la réponse :**  
J'ai utilisé le jeton pour essayer de faire le push de mon projet.

**Vérification :**  
La connexion a fonctionné, mais j'ai rencontré un autre problème lors de l'envoi du projet.

---

### Entrée 3 : Envoi des fichiers sur GitHub

- **Date :** 18/12/2026
- **Auteur :** Harena
- **Objectif :** Comprendre si tous les fichiers du projet doivent être sur GitHub.

**Prompt utilisé :**
> apres ca est ce que tout nos projet et code devrons etre dedans ou juste le readme venant de github?

**Résumé de la réponse :**  
ChatGPT m'a expliqué que `git add .` permet de préparer les fichiers, `git commit` de les enregistrer et `git push` de les envoyer sur GitHub.

**Comment j'ai utilisé la réponse :**  
J'ai utilisé ces commandes pour ajouter et enregistrer les fichiers de mon projet.

**Vérification :**  
J'ai réussi à créer un commit contenant 18 fichiers.

---

### Entrée 4 : Problème avec le dépôt GitHub

- **Date :** 18/12/2026
- **Auteur :** Harena
- **Objectif :** Comprendre pourquoi je ne voyais toujours pas les fichiers sur GitHub.

**Prompt utilisé :**
> il n y a encore rien dans notre depot git pourtant

**Résumé de la réponse :**  
ChatGPT a regardé les commandes que j'avais exécutées et m'a expliqué que le dépôt local et le dépôt GitHub avaient des historiques différents.

**Comment j'ai utilisé la réponse :**  
J'ai appris qu'il fallait d'abord récupérer les modifications du dépôt distant avant de refaire le push.

**Vérification :**  
Le dépôt GitHub affichait encore seulement le README. Je devais donc encore terminer la synchronisation.

---

### Entrée 5 : Ouvrir le projet dans VS Code

- **Date :** 18/12/2026
- **Auteur :** Harena
- **Objectif :** Savoir comment ouvrir le projet déjà cloné dans VS Code.

**Prompt utilisé :**
> ou on ouvre le dossier dans vscode dans gitlab si c est deja clone

**Résumé de la réponse :**  
ChatGPT m'a montré comment ouvrir le projet avec la commande `code .` ou directement depuis le menu de VS Code.

**Comment j'ai utilisé la réponse :**  
J'ai appris à ouvrir le dossier du projet dans VS Code pour pouvoir travailler dessus.

---

## 2. Les difficultés rencontrées

| Difficultés | Ce que j'ai compris / Solution |
|---|---|
| Je n'arrivais pas à me connecter à GitHub avec mon mot de passe. | J'ai appris qu'il fallait utiliser un jeton personnel. |
| La branche `main` n'existait pas au début. | J'ai