<?php

namespace Database\Seeders;

use App\Models\Actualite;
use App\Models\AppelProjet;
use App\Models\Artiste;
use App\Models\Candidature;
use App\Models\Categorie;
use App\Models\Direction;
use App\Models\Document;
use App\Models\Evenement;
use App\Models\Membre;
use App\Models\Message;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Données FICTIVES pour le Ministère de la Culture et des Industries Créatives.
 * Projet pédagogique : aucun contenu ne reflète une information officielle.
 */
class ContenuSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@culture-creative.test')->firstOrFail();

        // --- Directions et membres ---------------------------------------
        $directions = [];
        $defs = [
            ['Musique et Spectacle Vivant', 'DMSV', 'Soutien aux artistes, aux salles et aux festivals de musique, de théâtre et de danse.', 'Directrice de la Musique et du Spectacle Vivant', 'Élodie Marchand'],
            ['Cinéma et Animation', 'DCA', 'Accompagnement de la production de films, de séries et de films d\'animation.', 'Directeur du Cinéma et de l\'Animation', 'Samuel Okoro'],
            ['Manga, Bande Dessinée et Édition', 'DMBE', 'Promotion des auteurs, des éditeurs et de la lecture de manga et de bande dessinée.', 'Directrice du Manga et de l\'Édition', 'Naomi Delcourt'],
            ['Mode et Design', 'DMD', 'Valorisation des créateurs de mode, du design et de l\'artisanat contemporain.', 'Directeur de la Mode et du Design', 'Kevin Aubert'],
            ['Jeux Vidéo et Création Numérique', 'DJVN', 'Soutien aux studios de jeux vidéo et aux créateurs de contenus numériques.', 'Directrice des Jeux Vidéo et du Numérique', 'Léa Fontaine'],
            ['Droits d\'Auteur et Propriété Intellectuelle', 'DDAPI', 'Information et protection des droits des créateurs.', 'Directeur des Droits d\'Auteur', 'Marc Lemoine'],
        ];

        foreach ($defs as [$nom, $sigle, $description, $fonction, $responsable]) {
            $direction = Direction::create([
                'nom' => $nom,
                'sigle' => $sigle,
                'description' => $description,
            ]);
            Membre::create([
                'nom' => $responsable,
                'fonction' => $fonction,
                'direction_id' => $direction->id,
            ]);
            $directions[$sigle] = $direction;
        }

        // --- Catégories d'actualités -------------------------------------
        $categories = [];
        foreach (['Annonces', 'Festivals', 'Formation', 'Partenariats'] as $nom) {
            $categories[$nom] = Categorie::create(['nom' => $nom]);
        }

        // --- Actualités --------------------------------------------------
        $actualites = [
            ['Lancement du Fonds de soutien à la création', 'Un nouveau fonds est ouvert aux artistes et aux studios.', 'Le ministère lance un fonds destiné à soutenir les projets créatifs portés par les artistes, les auteurs et les studios. Les modalités de candidature sont détaillées dans la rubrique Appels à projets.', 'Annonces', '2027-01-12'],
            ['Ouverture du Festival national du manga', 'Trois jours de rencontres, d\'ateliers et d\'expositions.', 'Le festival réunit auteurs, dessinateurs et éditeurs autour d\'ateliers de dessin, de conférences et d\'une exposition consacrée à la jeune création.', 'Festivals', '2027-01-20'],
            ['Programme de formation aux métiers de l\'animation', 'Une formation gratuite de six mois pour les jeunes talents.', 'Ce programme propose des cours pratiques, des projets en équipe et une rencontre avec des professionnels du cinéma d\'animation.', 'Formation', '2027-02-02'],
            ['Partenariat avec les studios de jeux vidéo', 'Un accord pour accompagner les premiers projets des studios.', 'Le ministère signe un partenariat visant à faciliter l\'accès au financement, aux outils de production et aux espaces de travail partagés.', 'Partenariats', '2027-02-15'],
            ['Guide pratique des droits d\'auteur', 'Un document pour comprendre et protéger ses créations.', 'La direction des droits d\'auteur publie un guide clair à destination des créateurs : comment protéger une œuvre, comment la déclarer, que faire en cas de litige.', 'Annonces', '2027-02-28'],
        ];

        foreach ($actualites as [$titre, $resume, $contenu, $categorie, $date]) {
            Actualite::create([
                'titre' => $titre,
                'resume' => $resume,
                'contenu' => $contenu,
                'date_publication' => $date,
                'statut' => 'publie',
                'categorie_id' => $categories[$categorie]->id,
                'user_id' => $admin->id,
            ]);
        }

        // --- Événements --------------------------------------------------
        $evenements = [
            ['Festival national du manga', 'Rencontres, ateliers et exposition.', 'Palais des Arts', '2027-03-12 10:00:00', '2027-03-14 18:00:00', 'DMBE'],
            ['Nuit de la musique', 'Concerts gratuits dans plusieurs salles de la ville.', 'Place de la Culture', '2027-04-03 18:00:00', '2027-04-03 23:59:00', 'DMSV'],
            ['Semaine du film d\'animation', 'Projections, masterclasses et rencontres.', 'Cinéma Horizon', '2027-05-10 09:00:00', '2027-05-16 20:00:00', 'DCA'],
            ['Salon de la mode et du design', 'Défilés, stands de créateurs et ateliers.', 'Centre des Expositions', '2027-06-05 10:00:00', '2027-06-07 19:00:00', 'DMD'],
        ];

        foreach ($evenements as [$titre, $description, $lieu, $debut, $fin, $sigle]) {
            Evenement::create([
                'titre' => $titre,
                'description' => $description,
                'lieu' => $lieu,
                'date_debut' => $debut,
                'date_fin' => $fin,
                'direction_id' => $directions[$sigle]->id,
            ]);
        }

        // --- Documents (fichiers à ajouter dans storage/app/public/documents) ----
        $documents = [
            ['Guide pratique des droits d\'auteur', 'guide', '2027-02-28', 'DDAPI'],
            ['Règlement du Fonds de soutien à la création', 'reglement', '2027-01-12', 'DMSV'],
            ['Rapport d\'activité 2026 (exemple)', 'rapport', '2027-03-01', null],
        ];

        foreach ($documents as [$titre, $type, $date, $sigle]) {
            Document::create([
                'titre' => $titre,
                'type' => $type,
                'date_publication' => $date,
                'direction_id' => $sigle ? $directions[$sigle]->id : null,
            ]);
        }

        // --- Artistes et œuvres -----------------------------------------
        $artistes = [
            ['Amina Kessler', 'Illustration et manga', 'Illustratrice et autrice de manga, elle explore les récits de la jeunesse urbaine.', [['Les Toits de l\'aube', 2025], ['Carnet de nuit', 2026]]],
            ['Théo Lambert', 'Cinéma d\'animation', 'Réalisateur de courts métrages d\'animation en papier découpé.', [['Le Voyage du papier', 2024]]],
            ['Collectif Horizon', 'Musique électronique', 'Collectif de producteurs mêlant sons traditionnels et électronique.', [['Fréquences', 2026], ['Courants', 2025]]],
        ];

        foreach ($artistes as [$nom, $discipline, $biographie, $oeuvres]) {
            $artiste = Artiste::create([
                'nom' => $nom,
                'discipline' => $discipline,
                'biographie' => $biographie,
            ]);
            foreach ($oeuvres as [$titre, $annee]) {
                Oeuvre::create([
                    'titre' => $titre,
                    'description' => 'Œuvre fictive présentée dans la galerie du ministère.',
                    'annee' => $annee,
                    'artiste_id' => $artiste->id,
                ]);
            }
        }

        // --- Appels à projets et candidature d'exemple -------------------
        $ouvert = AppelProjet::create([
            'titre' => 'Fonds de soutien à la création 2027',
            'description' => 'Appel destiné aux artistes, auteurs et studios qui souhaitent financer un projet de création original.',
            'date_ouverture' => '2027-01-12',
            'date_limite' => '2027-04-30',
            'statut' => 'ouvert',
            'direction_id' => $directions['DMSV']->id,
        ]);

        AppelProjet::create([
            'titre' => 'Résidence d\'auteurs de bande dessinée 2026',
            'description' => 'Résidence de trois mois pour développer un projet de bande dessinée.',
            'date_ouverture' => '2026-09-01',
            'date_limite' => '2026-11-15',
            'statut' => 'clos',
            'direction_id' => $directions['DMBE']->id,
        ]);

        Candidature::create([
            'nom_candidat' => 'Candidat Exemple',
            'email' => 'candidat@exemple.test',
            'telephone' => '00000000',
            'titre_projet' => 'Projet de court métrage d\'animation',
            'description' => 'Candidature fictive pour tester l\'espace administration.',
            'statut' => 'en_attente',
            'appel_projet_id' => $ouvert->id,
        ]);

        // --- Messages de contact d'exemple ------------------------------
        Message::create([
            'nom' => 'Visiteur Exemple',
            'email' => 'visiteur@exemple.test',
            'sujet' => 'Question sur les festivals',
            'contenu' => 'Bonjour, où trouver le programme complet du festival du manga ?',
        ]);
    }
}
