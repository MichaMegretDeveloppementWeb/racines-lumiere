<?php

declare(strict_types=1);

namespace Database\Seeders\Content;

use App\Enums\Review\ReviewSource;
use App\Models\Review;
use Illuminate\Database\Seeder;

/**
 * The Booksy and Google reviews, copied word for word, typos and line breaks included.
 *
 * @phpstan-type ReviewRow array{slug: string, source: ReviewSource, author_name: string, rating: int, body: ?string, reviewed_on: ?string, treatment_label: ?string, position: int, is_visible: bool}
 */
class ReviewSeeder extends Seeder
{
    use BuildsRows;

    private const array UPDATED_COLUMNS = [
        'source', 'author_name', 'rating', 'body', 'reviewed_on', 'treatment_label', 'position', 'is_visible',
    ];

    /**
     * Seed the reviews.
     */
    public function run(): void
    {
        $this->writeReviews($this->reviews());
    }

    /**
     * Write every review in a single upsert.
     *
     * @param  list<ReviewRow>  $reviews
     */
    public function writeReviews(array $reviews): void
    {
        Review::query()->upsert($this->rowsFor(Review::class, $reviews), uniqueBy: ['slug'], update: self::UPDATED_COLUMNS);
    }

    /**
     * The reviews from the most recent, the Google ones placed by the age Google gives them.
     *
     * @return list<ReviewRow>
     */
    private function reviews(): array
    {
        return [
            $this->booksy(10, 'zoee-2026-12-18', 'Zoée', '2026-12-18', 'Kobido', 'Un soin magique avec une personne formidable. Un moment de détente et de bien-être incroyable.'),
            $this->booksy(20, 'dole-2026-12-18', 'Dole', '2026-12-18', 'Le Drainage Osmotic', 'Super expérience hier avec Lorie pour un massage drainant. Le lieu est très chaleureux et bien pensé, on s’y sent tout de suite bien. Je recommande et je reviendrai avec plaisir !'),
            $this->booksy(30, 'edon-2026-12-16', 'Edon', '2026-12-16', 'Sourcils', 'Très satisfaite de la prestation, les esthéticiennes sont agréables, accueillantes mais surtout professionnelles. Je recommande.'),
            $this->google(40, 'google-myriam-m', 'Myriam M.', "L'expertise, la douceur, l'empathie se marient pour une expérience de bien être rare 💖\nLa prise en charge commence avant le soin avec un moment d'échange puis de \"recentrage\" sur soi pour être dans les meilleurs conditions pour profiter du soin.\nSoin qui est d'une très haute qualité (j'étais entre les mains expertes d'Aurore).\nPuis l'expérience se termine avec des conseils personnalisés. J'ai adoré !!!\nLe lieu est très beau, l'environnement est très calme et en bonus il est facile de se garer gratuitement à côté.\nÀ offrir, s'offrir ou se faire offrir 🥰"),
            $this->booksy(50, 'ducrot-2026-12-11', 'DUCROT', '2026-12-11', 'Lèvres', null),
            $this->google(60, 'google-marc-m', 'Marc M.', null),
            $this->booksy(70, 'cardot-2026-11-30', 'Cardot', '2026-11-30', 'Rituel Visage & Âme', 'merci Lorie pour cette parenthèse enchantée'),
            $this->google(80, 'google-elodie-p', 'Elodie P.', "J’ai vécu un véritable moment de pur bien-être entre les mains d’Aurore. ❤️\n\nSa gentillesse, sa douceur et sa bienveillance sont tout simplement incroyables. Le soin signature est une véritable invitation à l’éveil des sens, une parenthèse hors du temps qui permet un lâcher-prise profond… et pourtant, ce n’est pas quelque chose qui m’est facile habituellement. Aurore sait créer un cocon dans lequel on se sent immédiatement en confiance, écoutée et pleinement considérée.\n\nEt que dire de tous ses précieux conseils ! Au-delà du soin, elle prend le temps d’échanger et de comprendre nos besoins. Ce temps accordé, cette attention et ce professionnalisme sont tout aussi précieux que le soin lui-même.\n\nJe ressors profondément reconnaissante de ce moment, à la fois apaisée, ressourcée et enrichie de conseils précieux ! ✨"),
            $this->google(90, 'google-mg-photos', 'MG Photos', 'Lorie et Aurore sont d\'une bienveillance rare et m\'ont permis de me relâcher totalement dans le cocon personnalisé qu\'elles ont pu me créer, je me suis rendue compte que j\'en avais vraiment besoin. J\'ai passé un moment merveilleux, il est clair que je reviendrai'),
            $this->booksy(100, 'catjy-2026-11-28', 'Catjy', '2026-11-28', 'Rituel Revenir à soi', "tres bon accueil\nsoin adapte a chaque client\nLorie est une professionnelle tres appliquee a l ecoute \nje reviendrais avec grand plaisir"),
            $this->booksy(110, 'mirlit-2026-11-25', 'Mirlit', '2026-11-25', 'Rituel Revenir à soi et sourcils', 'Des mains magiques, une écoute parfaite et un soin génial., l’accueil super. Je recommande les yeux fermés'),
            $this->booksy(120, 'rambaud-2026-11-21', 'Rambaud', '2026-11-21', 'Rituel Revenir à soi', "Un pur moment de bonheur ❤️\nLorie est très à l'écoute, bienveillante: heureuse de l'avoir retrouvée! J'ai passé un très bon moment: je suis sortie détendue et apaisée. Vivement le prochain soin!"),
            $this->booksy(130, 'eleonore-2026-11-15', 'Eléonore', '2026-11-15', 'Rituel complet Corps & Visage', 'Un merveilleux moment suspendu avec Aurore, et sa douceur. Aurore est adorable, elle prends le temps de nous offrir notre moment et adapte l’ensemble de notre expérience à nos besoins, nos ressentis. Merci à toi, je recommande à toute personne ressentant le besoin de s’ancrer et de se mettre dans sa petite bulle.'),
            $this->booksy(140, 'zoee-2026-11-14', 'Zoée', '2026-11-14', 'Rituel Revenir à soi', 'Aurore est une vraie magicienne 🙏🏻'),
            $this->booksy(150, 'charles-2026-11-12', 'Charles', '2026-11-12', 'Rituel complet Corps & Visage', 'Dès l’entrée on a envie de déposer ses chaussures et de se glisser sous un plaide 😂le côté cocooning te prépare au lâché prise.un vrai moment pour soi ❤️'),
            $this->booksy(160, 'emilie-2026-11-12', 'Emilie', '2026-11-12', 'Jambes complètes et maillot', 'Comme d’habitude au top, tellement heureuse de vous retrouver 😊 passionnée, chaleureuses, produits et prestations de qualité.'),
            $this->booksy(170, 'guillermont-2026-11-10', 'GUILLERMONT', '2026-11-10', 'Rituel Revenir à soi', 'J’ai réalisé un massage du corps avec Aurore. C’était un moment incroyable. Aurore propose plus qu’un simple massage, j’ai vécu un moment de déconnexion totale avec une approche personnelle et spirituelle. C’était un soin d’exception.'),
            $this->booksy(180, 'estelle-2026-11-09', 'Estelle', '2026-11-09', 'Rituel Revenir à soi', "Un grand merci  à Lorie pour ce soin.\nElle a su être à l’écoute, douce et bienveillante. \nJ'ai déjà hâte d'y retourner !"),
            $this->booksy(190, 'estelle-2026-11-08', 'Estelle', '2026-11-08', 'Rituel Revenir à soi', "Un très bel institut, décoré avec beaucoup de goût et un vrai souci du détail ✨\nAurore et Lorie sont souriantes et accueillantes. \nUne superbe expérience 🌸"),
            $this->booksy(200, 'franc-2026-11-04', 'Franc', '2026-11-04', 'Forfait épilation', 'Mon rdv etait parfait . Professionnalisme de Autore et Lorie est juste extraordinaire 👌'),
            $this->booksy(210, 'le-curieux-belfond-2026-08-05', 'Le Curieux-Belfond', '2026-08-05', 'Épilations', 'Je recommande sans hésiter ! Un grand merci pour votre professionnalisme, votre gentillesse et votre bienveillance. On se sent tout de suite en confiance, le travail est soigné et le résultat est toujours impeccable. C’est un vrai plaisir de venir.'),
            $this->google(220, 'google-marie', 'Marie', "Aurore est une véritable experte dans son domaine. Une fois que vous avez testé un soin avec elle, il est tout simplement impossible de passer entre d’autres mains !\n\nAvec mon mari, nous sommes des clients fidèles, et ce n’est pas un hasard. Les soins d’Aurore vont bien au-delà d’un simple moment de bien-être : on en ressort profondément détendu, reboosté et rempli d’une belle énergie.\n\nEn plus de son immense professionnalisme, Aurore est d’une gentillesse, d’une douceur et d’une bienveillance rares. Elle prend le temps, est à l’écoute et met tout son cœur dans ce qu’elle fait.\n\nUn immense merci, Aurore, pour tous ces merveilleux moments. Nous avons déjà hâte de revenir. À très vite !"),
            $this->google(230, 'google-annabelle-l', 'Annabelle L.', "Un très beau moment de lâcher-prise. Je me suis sentie accueillie avec douceur et mise en confiance dès le début.\n\nLe soin va bien au-delà d’un simple massage : Aurore prend le temps de ressentir notre état et d’adapter le soin en fonction de nos besoins du moment. Tout est pensé (toucher, huiles, odeurs, musique), ce qui rend l’expérience vraiment complète.\n\nJ’ai particulièrement apprécié le serrage à la fin, très enveloppant et apaisant. Un moment dont j’avais vraiment besoin. Je recommande ! Merci Aurore"),
            $this->booksy(240, 'sampaio-2026-04-02', 'Sampaio', '2026-04-02', 'Rituel Aura Botanica', 'J\'ai passé un moment exceptionnel entre les mains d\'Aurore. Elle prend le temps d\'offrir une réelle parenthèse et les soins sont au top aussi. Je recommande vivement, pour les soins, l\'accompagnement, l\'écoute et le professionnalisme'),
            $this->google(250, 'google-alexandra-b', 'Alexandra B.', "Merci infiniment pour ce merveilleux moment de lâcher-prise, entre douceur et bienveillance.\nJe recommande les yeux fermés."),
            $this->google(260, 'google-barbara-h', 'Barbara H.', "Un véritable moment hors du temps.\nAurore est incroyablement, à l’écoute et propose des soins totalement sur mesure, en douceur et avec une bienveillance rare. Chaque geste est pensé, attentionné, et l’utilisation de produits naturels ajoute encore plus de sérénité à l’expérience. La musique, l’atmosphère… tout est réuni pour offrir une parenthèse de bien-être profonde.\n\nJe ressors apaisée, recentrée, detendue..... Je recommande +++ !"),
            $this->google(270, 'google-tamara-d', 'Tamara D.', 'J’ai eu la chance de découvrir le rituel proposé par Aurore, et je peux vous dire avec beaucoup d’expérience que c’est l’un des moments avec le plus de présence, de bienveillance et de soutenance que j’ai expérimenté de ma vie. Un vrai moment de ressourcement, de lâcher prise et de Bien Etre, que je conseille à tout le monde de s’offrir ou d’offrir.'),
            $this->booksy(280, 'david-2025-12-01', 'David', '2025-12-01', 'Massage', 'C\'était une première pour moi, massage très agréable   et relaxant, masseuse très agréable, professionnelle et sympathique.Seance malheureusement trop courte😋.Je reviendrai.'),
            $this->booksy(290, 'helene-2025-12-01', 'Hélène', '2025-12-01', 'Épilation', 'L’épilation n’est jamais un moment très facile à vivre mais j’avais une super esthéticienne qui m’a fait passer un moment agréable. Je recommande.'),
            $this->booksy(300, 'alain-2025-12-01', 'Alain', '2025-12-01', null, 'Une excellente adresse ou l on est toujours très bien reçu et chouchouté avec un soin particulier.'),
            $this->booksy(310, 'zoee-2025-12-01', 'Zoée', '2025-12-01', null, 'Cet institut est un petit coin de paradis :)'),
        ];
    }

    /**
     * A Booksy review, dated, with the treatment named as the site names it when Booksy gives one.
     *
     * @return ReviewRow
     */
    private function booksy(int $position, string $slug, string $authorName, string $reviewedOn, ?string $treatmentLabel, ?string $body): array
    {
        return $this->review($position, $slug, ReviewSource::Booksy, $authorName, $reviewedOn, $treatmentLabel, $body);
    }

    /**
     * A Google review, undated because Google only gives its age, its author as a first name and an initial.
     *
     * @return ReviewRow
     */
    private function google(int $position, string $slug, string $authorName, ?string $body): array
    {
        return $this->review($position, $slug, ReviewSource::Google, $authorName, null, null, $body);
    }

    /**
     * @return ReviewRow
     */
    private function review(
        int $position,
        string $slug,
        ReviewSource $source,
        string $authorName,
        ?string $reviewedOn,
        ?string $treatmentLabel,
        ?string $body,
    ): array {
        return [
            'slug' => $slug,
            'source' => $source,
            'author_name' => $authorName,
            'rating' => 5,
            'body' => $body,
            'reviewed_on' => $reviewedOn,
            'treatment_label' => $treatmentLabel,
            'position' => $position,
            'is_visible' => true,
        ];
    }
}
