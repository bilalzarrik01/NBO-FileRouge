# Diagramme de cas d'utilisation

La version PlantUML ci-dessous est la version UML stricte: elle affiche les acteurs avec le symbole standard et place `Stripe` a droite comme systeme externe.

```plantuml
@startuml
left to right direction
skinparam packageStyle rectangle

actor Visiteur
actor Passager
actor Administrateur as Admin
actor Stripe

rectangle "Systeme NBO Transport" {
  usecase "Consulter la page d'accueil" as UC_Accueil
  usecase "Creer un compte" as UC_Compte
  usecase "Se connecter" as UC_Login
  usecase "Consulter les services" as UC_Services
  usecase "Consulter les lignes et arrets" as UC_Lignes
  usecase "Acheter un ticket" as UC_Achat
  usecase "Confirmer une commande" as UC_Confirmer
  usecase "Payer en ligne" as UC_Payer
  usecase "Consulter le ticket / QR code" as UC_QR
  usecase "Recharger une carte" as UC_Recharge
  usecase "Prendre un rendez-vous" as UC_RDV
  usecase "Envoyer une demande support" as UC_Support
  usecase "Modifier le profil" as UC_Profil
  usecase "Supprimer le compte" as UC_Suppression

  usecase "Consulter le tableau de bord admin" as UC_Dashboard
  usecase "Gerer les lignes et arrets" as UC_Lignes_Admin
  usecase "Consulter les demandes support" as UC_Demandes
  usecase "Traiter une demande support" as UC_Traiter
  usecase "Suivre les paiements et activites" as UC_Paiements

  usecase "Creer une session de paiement" as UC_Session
  usecase "Recevoir le webhook paiement" as UC_Webhook
}

Visiteur --> UC_Accueil
Visiteur --> UC_Compte
Visiteur --> UC_Login

Passager --> UC_Services
Passager --> UC_Lignes
Passager --> UC_Achat
Passager --> UC_Recharge
Passager --> UC_RDV
Passager --> UC_Support
Passager --> UC_Profil
Passager --> UC_Suppression

Admin --> UC_Dashboard
Admin --> UC_Lignes_Admin
Admin --> UC_Demandes
Admin --> UC_Traiter
Admin --> UC_Paiements

UC_Achat .> UC_Confirmer : <<include>>
UC_Confirmer .> UC_Payer : <<include>>
UC_Recharge .> UC_Payer : <<include>>
UC_Payer .> UC_Session : <<include>>

UC_QR .> UC_Achat : <<extend>>
UC_Traiter .> UC_Demandes : <<extend>>
UC_Webhook .> UC_Payer : <<extend>>

Stripe -left-> UC_Session
Stripe -left-> UC_Webhook
@enduml
```

## Version Mermaid

Mermaid ne possede pas de vrai diagramme use-case UML avec stick actors. Cette version reste utile pour GitHub/Markdown, mais la version PlantUML est celle a presenter comme UML strict.

```mermaid
flowchart LR
    subgraph Acteurs["Acteurs"]
        direction TB
        Visiteur["fa:fa-user Visiteur"]
        Passager["fa:fa-user Passager"]
        Admin["fa:fa-user-tie Administrateur"]
    end

    subgraph Systeme["Systeme NBO Transport"]
        direction TB
        UC_Accueil([Consulter la page d'accueil])
        UC_Compte([Creer un compte])
        UC_Login([Se connecter])
        UC_Services([Consulter les services])
        UC_Lignes([Consulter les lignes et arrets])
        UC_Achat([Acheter un ticket])
        UC_Confirmer([Confirmer une commande])
        UC_Payer([Payer en ligne])
        UC_QR([Consulter le ticket / QR code])
        UC_Recharge([Recharger une carte])
        UC_RDV([Prendre un rendez-vous])
        UC_Support([Envoyer une demande support])
        UC_Profil([Modifier le profil])
        UC_Suppression([Supprimer le compte])

        UC_Dashboard([Consulter le tableau de bord admin])
        UC_Lignes_Admin([Gerer les lignes et arrets])
        UC_Demandes([Consulter les demandes support])
        UC_Traiter([Traiter une demande support])
        UC_Paiements([Suivre les paiements et activites])

        UC_Session([Creer une session de paiement])
        UC_Webhook([Recevoir le webhook paiement])
    end

    Stripe["fa:fa-credit-card Stripe"]

    Visiteur --> UC_Accueil
    Visiteur --> UC_Compte
    Visiteur --> UC_Login

    Passager --> UC_Services
    Passager --> UC_Lignes
    Passager --> UC_Achat
    Passager --> UC_Recharge
    Passager --> UC_RDV
    Passager --> UC_Support
    Passager --> UC_Profil
    Passager --> UC_Suppression

    Admin --> UC_Dashboard
    Admin --> UC_Lignes_Admin
    Admin --> UC_Demandes
    Admin --> UC_Traiter
    Admin --> UC_Paiements

    UC_Achat -.->|"<<include>>"| UC_Confirmer
    UC_Confirmer -.->|"<<include>>"| UC_Payer
    UC_Recharge -.->|"<<include>>"| UC_Payer
    UC_Payer -.->|"<<include>>"| UC_Session

    UC_QR -.->|"<<extend>>"| UC_Achat
    UC_Traiter -.->|"<<extend>>"| UC_Demandes
    UC_Webhook -.->|"<<extend>>"| UC_Payer

    Stripe --> UC_Session
    Stripe --> UC_Webhook
```

## Acteurs

- **Visiteur**: utilisateur non connecte qui consulte l'accueil, cree un compte ou se connecte.
- **Passager**: utilisateur connecte qui achete des tickets, recharge une carte, prend rendez-vous et contacte le support.
- **Administrateur**: utilisateur avec le role `admin`, responsable des lignes, demandes support, paiements et activites.
- **Stripe**: systeme externe utilise pour les sessions de paiement et les webhooks.
