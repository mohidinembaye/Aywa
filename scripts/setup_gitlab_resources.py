#!/usr/bin/env python3
"""
Script d'automatisation pour la création des Labels, Milestones et Issues
sur le dépôt GitLab AYWA (https://gitlab.com/aywa-aywa/aywa-aywa).

Usage:
    python3 scripts/setup_gitlab_resources.py <GITLAB_PERSONAL_ACCESS_TOKEN>
"""

import sys
import json
import urllib.request
import urllib.error
import urllib.parse

PROJECT_PATH = "aywa-aywa/aywa-aywa"
ENCODED_PROJECT = urllib.parse.quote(PROJECT_PATH, safe="")
BASE_URL = f"https://gitlab.com/api/v4/projects/{ENCODED_PROJECT}"

LABELS = [
    # Types
    {"name": "type::feat", "color": "#0052CC", "description": "Nouvelle fonctionnalité métier ou applicative"},
    {"name": "type::fix", "color": "#D93F0B", "description": "Correction d'un bug ou d'une anomalie"},
    {"name": "type::chore", "color": "#6C757D", "description": "Tâche de maintenance, configuration ou gouvernance"},
    {"name": "type::docs", "color": "#17A2B8", "description": "Documentation technique, architecture ou DevLog"},
    {"name": "type::test", "color": "#28A745", "description": "Ajout ou amélioration de tests automatisés"},
    {"name": "type::ci", "color": "#FFC107", "description": "Modification du pipeline GitLab CI/CD"},
    {"name": "type::build", "color": "#6610F2", "description": "Dépendances, Composer, Docker ou build"},
    {"name": "type::refactor", "color": "#20C997", "description": "Réorganisation du code sans changement fonctionnel"},

    # Priorités
    {"name": "prio::P0-urgent", "color": "#DC3545", "description": "Bloquant critique (hotfix, sécurité, pipeline cassé)"},
    {"name": "prio::P1-important", "color": "#FD7E14", "description": "Requis pour l'incrément en cours ou DoD"},
    {"name": "prio::P2-normal", "color": "#6C757D", "description": "Amélioration standard planifiée"},

    # Statuts
    {"name": "status::todo", "color": "#E2E3E5", "description": "À faire (Backlog de l'incrément)"},
    {"name": "status::in_progress", "color": "#CCE5FF", "description": "En cours de développement"},
    {"name": "status::review", "color": "#FFF3CD", "description": "En relecture par Fatoumata Binetou DIA (@binetou)"},
    {"name": "status::done", "color": "#D4EDDA", "description": "Validé et fusionné dans develop"},

    # Incréments
    {"name": "inc::I00", "color": "#4285F4", "description": "I0 · Gouvernance GitLab et premier Laravel"},
    {"name": "inc::I01", "color": "#4285F4", "description": "I1 · Laravel dans Docker & /health"},
    {"name": "inc::I02", "color": "#4285F4", "description": "I2 · Socle Laravel, MVC et points d'extension"},
    {"name": "inc::I03", "color": "#4285F4", "description": "I3 · Base de données et contrats partagés"},
    {"name": "inc::I04", "color": "#34A853", "description": "I4 · Connexion, droits et espaces Hôte / Agent / Admin"},
    {"name": "inc::I05", "color": "#FBBC05", "description": "I5 · Création des tickets"},
    {"name": "inc::I06", "color": "#EA4335", "description": "I6 · File unique et FIFO"},
    {"name": "inc::I07", "color": "#9C27B0", "description": "I7 · Appel, présence et absents"},
    {"name": "inc::I08", "color": "#FF9800", "description": "I8 · Estimation et notifications"},
    {"name": "inc::I09", "color": "#009688", "description": "I9 · Jobs, Queues, Commands, Scheduler"},
    {"name": "inc::I10", "color": "#3F51B5", "description": "I10 · API, Web, temps réel et stockage"},
    {"name": "inc::I11", "color": "#795548", "description": "I11 · Qualité, sécurité et audit"},
    {"name": "inc::I12", "color": "#607D8B", "description": "I12 · Tests et validation finale"},
    {"name": "inc::I13", "color": "#E91E63", "description": "I13 · Écran d'appel vocal et ticket rapide"},
]

MILESTONES = [
    {"title": "v0.0.0", "description": "Gouvernance GitLab et premier Laravel"},
    {"title": "v0.1.0", "description": "Laravel dans Docker & /health"},
    {"title": "v0.2.0", "description": "Socle Laravel, MVC et points d'extension"},
    {"title": "v0.3.0", "description": "Base de données et contrats partagés"},
    {"title": "v0.4.0", "description": "Connexion, droits et espaces Hôte / Agent / Admin"},
    {"title": "v0.5.0", "description": "Création des tickets"},
    {"title": "v0.6.0", "description": "File unique et FIFO"},
    {"title": "v0.7.0", "description": "Appel, présence et absents"},
    {"title": "v0.8.0", "description": "Estimation et notifications"},
    {"title": "v0.9.0", "description": "Jobs, Queues, Commands, Scheduler"},
    {"title": "v0.10.0", "description": "API, Web, temps réel et stockage"},
    {"title": "v0.11.0", "description": "Qualité, sécurité et audit"},
    {"title": "v1.0.0", "description": "Tests et validation finale (Release v1.0.0)"},
    {"title": "v1.1.0", "description": "Écran d'appel, tickets rapides et améliorations"},
]

ISSUES = [
    {
        "title": "[Incrément I0] Gouvernance GitLab et premier Laravel",
        "description": "### Objectif\nMettre en place un dépôt GitLab bien organisé, avec un Laravel simple qui sert au premier déploiement.\n\n### Condition de passage\nLes membres et les rôles sont configurés. main et develop sont protégées. Le Laravel simple démarre et sa page d'accueil s'affiche. Le pipeline minimal est vert. Le tag v0.0.0 est posé sur main.\n\n- **Responsable** : Fatoumata Binetou DIA (@binetou)\n- **Branche** : `chore/i00-gouvernance-gitlab`",
        "labels": "type::chore,inc::I00,prio::P1-important,status::done",
        "milestone": "v0.0.0"
    },
    {
        "title": "[Incrément I1] Laravel dans Docker",
        "description": "### Objectif\nFaire tourner dans Docker le Laravel simple de l'I0, avec une base MySQL, et répondre sur la page /health.\n\n### Condition de passage\nLe dépôt peut être cloné. L'application démarre avec docker compose up. La page /health répond. Le pipeline est vert.\n\n- **Responsable** : Fatoumata Binetou DIA (@binetou)\n- **Branche** : `feat/i01-init-laravel-docker`",
        "labels": "type::feat,inc::I01,prio::P1-important,status::todo",
        "milestone": "v0.1.0"
    },
    {
        "title": "[Incrément I2] Socle Laravel, MVC et points d'extension",
        "description": "### Objectif\nFaire répondre le Web (Blade) et l'API (JSON) à travers Nginx et PHP-FPM, avec un Service partagé. Préparer des points d'extension modulaires.\n\n### Condition de passage\nLe Web et l'API répondent via Nginx et PHP-FPM. Un module factice s'enregistre (route, provider, seeder, menu, job CI, Compose) sans modifier aucun fichier partagé.\n\n- **Responsable** : Fatoumata Binetou DIA (@binetou)\n- **Branche** : `feat/i02-socle-mvc`",
        "labels": "type::feat,inc::I02,prio::P1-important,status::todo",
        "milestone": "v0.2.0"
    },
    {
        "title": "[Incrément I3] Base de données et contrats partagés",
        "description": "### Objectif\nCréer le modèle de données complet et les contrats partagés. Publier les modèles, enums, interfaces, Events, DTOs et Fakes.\n\n### Condition de passage\nmigrate:fresh --seed fonctionne, les relations sont cohérentes, les UID sont générés automatiquement, et les contrats et Fakes sont publiés.\n\n- **Responsable** : Fatoumata Binetou DIA (@binetou)\n- **Branche** : `feat/i03-base-donnees-contrats`",
        "labels": "type::feat,inc::I03,prio::P1-important,status::todo",
        "milestone": "v0.3.0"
    },
    {
        "title": "[Incrément I4] Connexion, droits et espaces Hôte / Agent / Admin",
        "description": "### Objectif\nLes hôtes, les agents et les admins peuvent se connecter. Chacun voit et modifie seulement ce qui le concerne. Les trois espaces existent. L'usager reste sans compte.\n\n### Condition de passage\nChaque acteur accède uniquement à son périmètre. Les accès interdits sont testés et refusés.\n\n- **Responsable** : Ndiasse MBOW\n- **Branche** : `feat/i04-auth-espaces`",
        "labels": "type::feat,inc::I04,prio::P1-important,status::todo",
        "milestone": "v0.4.0"
    },
    {
        "title": "[Incrément I5] Création des tickets",
        "description": "### Objectif\nL'usager sans compte choisit un service et obtient un ticket, un code de suivi et un lien en direct. À l'accueil, l'Hôte prend un ticket pour une personne présente.\n\n### Condition de passage\nUn ticket est créé (en ligne ou par un Hôte) et se suit grâce à son code et son lien, sans aucun compte client.\n\n- **Responsable** : Dieynaba LENE\n- **Branche** : `feat/i05-creation-tickets`",
        "labels": "type::feat,inc::I05,prio::P1-important,status::todo",
        "milestone": "v0.5.0"
    },
    {
        "title": "[Incrément I6] File unique et FIFO",
        "description": "### Objectif\nLes tickets en ligne et sur place alimentent la même file dans l'ordre d'arrivée strict (FIFO). Position mise à jour en direct, agent averti du prochain ticket.\n\n### Condition de passage\nTickets en ligne et sur place forment une seule file ordonnée, sans jamais être appelés en double.\n\n- **Responsable** : Papa Mamadou DIOUF\n- **Branche** : `feat/i06-file-fifo`",
        "labels": "type::feat,inc::I06,prio::P1-important,status::todo",
        "milestone": "v0.6.0"
    },
    {
        "title": "[Incrément I7] Appel, présence et absents",
        "description": "### Objectif\nModéliser la vie complète d'un ticket. Un absent perd son tour, la file continue, et s'il revient il prend un nouveau ticket en fin de file.\n\n### Condition de passage\nUn absent ne bloque jamais la file. Chaque changement d'état est valide, noté dans l'historique et testé.\n\n- **Responsable** : Aissatou BARRY\n- **Branche** : `feat/i07-cycle-vie-ticket`",
        "labels": "type::feat,inc::I07,prio::P1-important,status::todo",
        "milestone": "v0.7.0"
    },
    {
        "title": "[Incrément I8] Estimation et notifications",
        "description": "### Objectif\nL'usager est informé sans rester dans la file : temps estimé dynamique et alertes progressives sur le canal choisi (email, SMS, WhatsApp).\n\n### Condition de passage\nCréer ou appeler un ticket reste instantané, même si l'envoi d'une alerte est lent ou échoue (asynchrone).\n\n- **Responsable** : Dieynaba LENE\n- **Branche** : `feat/i08-estimation-notifications`",
        "labels": "type::feat,inc::I08,prio::P1-important,status::todo",
        "milestone": "v0.8.0"
    },
    {
        "title": "[Incrément I9] Jobs, Queues, Commands, Scheduler",
        "description": "### Objectif\nMettre en place les traitements de fond : ouverture des files du jour à 00h00, expiration des tours dépassés, alertes différées et statistiques.\n\n### Condition de passage\nLes traitements secondaires s'exécutent en arrière-plan, peuvent être rejoués et ne bloquent jamais de requête HTTP.\n\n- **Responsable** : Aissatou BARRY\n- **Branche** : `feat/i09-jobs-scheduler`",
        "labels": "type::feat,inc::I09,prio::P1-important,status::todo",
        "milestone": "v0.9.0"
    },
    {
        "title": "[Incrément I10] API, Web, temps réel et stockage",
        "description": "### Objectif\nLe même métier alimente Blade et l'API JSON. Le suivi et la file se mettent à jour en direct (Reverb / WebSockets). Stockage abstrait (MinIO / S3).\n\n### Condition de passage\nLe métier n'est pas dupliqué entre le Web et l'API. Le suivi en direct et le stockage abstrait fonctionnent.\n\n- **Responsable** : Bamba SANKHE\n- **Branche** : `feat/i10-api-temps-reel-stockage`",
        "labels": "type::feat,inc::I10,prio::P1-important,status::todo",
        "milestone": "v0.10.0"
    },
    {
        "title": "[Incrément I11] Qualité, sécurité et audit",
        "description": "### Objectif\nRendre AYWA fiable et traçable : journalisation d'audit des actions critiques, limitation d'abus (rate limiting), analyses statiques et tableau de bord Admin.\n\n### Condition de passage\nLes actions importantes sont traçables, les accès protégés, la qualité vérifiée par Pint et Stan, et le tableau de bord Admin affiche statistiques et diagrammes.\n\n- **Responsable** : Ndiasse MBOW\n- **Branche** : `feat/i11-qualite-securite-audit`",
        "labels": "type::feat,inc::I11,prio::P1-important,status::todo",
        "milestone": "v0.11.0"
    },
    {
        "title": "[Incrément I12] Tests et validation finale",
        "description": "### Objectif\nMontrer qu'AYWA est correct, stable et reproductible : validation des 20 scénarios d'acceptation et release finale v1.0.0.\n\n### Condition de passage\nTous les scénarios sont validés, le pipeline est complet et la release AYWA v1.0.0 est taguée sur main.\n\n- **Responsable** : Les 5 développeurs + Fatoumata Binetou DIA\n- **Branche** : `release/i12-validation-finale`",
        "labels": "type::test,inc::I12,prio::P0-urgent,status::todo",
        "milestone": "v1.0.0"
    },
    {
        "title": "[Incrément I13] Écran d'appel, tickets rapides et améliorations",
        "description": "### Objectif\nRendre AYWA plus pratique après la v1.0.0 : gestion multi-guichets par service, ticket en 1-2 clics ou à la voix, report de tour, écran d'appel avec synthèse vocale.\n\n### Condition de passage\nLes guichets sont gérés, l'écran d'appel avec annonce vocale fonctionne, et le ticket rapide / report est opérationnel.\n\n- **Responsables** : Papa Mamadou DIOUF (Partie A) & Bamba SANKHE (Partie B)\n- **Branches** : `feat/i13-guichets-ecran-appel` et `feat/i13-ticket-rapide-report`",
        "labels": "type::feat,inc::I13,prio::P2-normal,status::todo",
        "milestone": "v1.1.0"
    }
]

def gitlab_request(endpoint, token, method="GET", data=None):
    url = f"{BASE_URL}/{endpoint}"
    req = urllib.request.Request(url, method=method)
    req.add_header("PRIVATE-TOKEN", token)
    req.add_header("Content-Type", "application/json")
    
    body = json.dumps(data).encode("utf-8") if data else None
    try:
        with urllib.request.urlopen(req, data=body) as resp:
            return json.loads(resp.read().decode("utf-8")), resp.status
    except urllib.error.HTTPError as e:
        content = e.read().decode("utf-8")
        return {"error": content}, e.code

def main():
    if len(sys.argv) < 2:
        print("Usage: python3 scripts/setup_gitlab_resources.py <GITLAB_TOKEN>")
        sys.exit(1)
        
    token = sys.argv[1].strip()
    
    print("=" * 60)
    print("CONFIGURATION AUTOMATISÉE DU PROJET GITLAB AYWA")
    print(f"Dépôt : {PROJECT_PATH}")
    print("=" * 60)

    # 1. Vérification de l'accès au projet
    proj, status = gitlab_request("", token)
    if status != 200:
        print(f"[-] Erreur d'accès au projet GitLab (HTTP {status}) : {proj}")
        print("Veuillez vérifier que le token possède les droits 'api'.")
        sys.exit(1)
    print(f"[+] Projet identifié avec succès : {proj.get('name_with_namespace')} (ID: {proj.get('id')})")

    # 2. Création des Labels
    print("\n[+] Création des Labels...")
    for lbl in LABELS:
        res, st = gitlab_request("labels", token, method="POST", data=lbl)
        if st in (200, 201):
            print(f"  [OK] Label créé : {lbl['name']}")
        elif st == 409 or "already exists" in str(res):
            print(f"  [EXISTE] Label déjà présent : {lbl['name']}")
        else:
            print(f"  [!] Label {lbl['name']} : {res}")

    # 3. Création des Milestones
    print("\n[+] Création des Milestones...")
    milestone_map = {}
    for ms in MILESTONES:
        res, st = gitlab_request("milestones", token, method="POST", data=ms)
        if st in (200, 201):
            print(f"  [OK] Milestone créé : {ms['title']}")
            milestone_map[ms['title']] = res.get('id')
        elif st == 409 or "already exists" in str(res):
            print(f"  [EXISTE] Milestone déjà présent : {ms['title']}")
        else:
            print(f"  [!] Milestone {ms['title']} : {res}")

    # Récupérer les IDs des milestones existants pour lier les issues
    existing_ms, _ = gitlab_request("milestones", token)
    if isinstance(existing_ms, list):
        for m in existing_ms:
            milestone_map[m.get('title')] = m.get('id')

    # 4. Création des Issues
    print("\n[+] Création des Issues (I0 à I13)...")
    for issue in ISSUES:
        issue_data = {
            "title": issue["title"],
            "description": issue["description"],
            "labels": issue["labels"]
        }
        ms_title = issue.get("milestone")
        if ms_title and ms_title in milestone_map:
            issue_data["milestone_id"] = milestone_map[ms_title]

        res, st = gitlab_request("issues", token, method="POST", data=issue_data)
        if st in (200, 201):
            print(f"  [OK] Issue #{res.get('iid')} créée : {issue['title']}")
        else:
            print(f"  [!] Issue {issue['title']} : {res}")

    print("\n" + "=" * 60)
    print("CONFIGURATION GITLAB TERMINÉE AVEC SUCCÈS !")
    print("=" * 60)

if __name__ == "__main__":
    main()
