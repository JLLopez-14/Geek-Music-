<?php
/**
 * Dados fictícios compartilhados entre o diretório (pages/artistas.php),
 * o perfil (pages/artista.php) e o detalhe da música (pages/musica.php).
 * Na ETAPA 2, esta fonte será substituída por consultas ao banco de dados.
 */

$artistas = [
    [
        'id' => 1,
        'nome' => 'Yumi Eclipse',
        'estilo' => 'J-pop / Anison',
        'generos' => ['J-pop', 'Anison'],
        'descricao' => 'Voz marcante em aberturas com energia de anime e refrões que grudam na memória.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=500&q=80',
        'links' => [
            ['label' => 'YouTube', 'url' => 'https://www.youtube.com/'],
        ],
    ],
    [
        'id' => 2,
        'nome' => 'Hiro Tanaka',
        'estilo' => 'Rock / Anime OST',
        'generos' => ['Rock', 'Anime OST'],
        'descricao' => 'Guitarras pesadas e climão épico para fãs de batalhas, shounens e títulos de ação.',
        'independente' => false,
        'foto' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=500&q=80',
        'links' => [
            ['label' => 'YouTube', 'url' => 'https://www.youtube.com/'],
        ],
    ],
    [
        'id' => 3,
        'nome' => 'Lia Kurogane',
        'estilo' => 'Synthwave / Game Music',
        'generos' => ['Synthwave', 'Game Music'],
        'descricao' => 'Paisagens neon, nostalgia de arcade e batidas eletrônicas para noites de gameplay.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=500&q=80',
        'links' => [
            ['label' => 'Spotify', 'url' => 'https://open.spotify.com/'],
        ],
    ],
    [
        'id' => 4,
        'nome' => 'Ryu Beats',
        'estilo' => 'Chiptune / Eletrônico',
        'generos' => ['Chiptune', 'Eletrônico'],
        'descricao' => 'Do 8-bit ao drop moderno, cria trilhas com alma de fase secreta e boss battle.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1521119989659-a83eee488004?auto=format&fit=crop&w=500&q=80',
        'links' => [
            ['label' => 'Spotify', 'url' => 'https://open.spotify.com/'],
            ['label' => 'YouTube', 'url' => 'https://www.youtube.com/'],
        ],
    ],
    [
        'id' => 5,
        'nome' => 'Sakura Noise',
        'estilo' => 'Metal Alternativo',
        'generos' => ['Metal', 'Alternativo'],
        'descricao' => 'Som intenso com letras sombrias, perfeito para quem curte animes dark e atmosfera pesada.',
        'independente' => false,
        'foto' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=500&q=80',
        'links' => [
            ['label' => 'YouTube', 'url' => 'https://www.youtube.com/'],
        ],
    ],
    [
        'id' => 6,
        'nome' => 'Neko Flow',
        'estilo' => 'Lo-fi / Chillhop',
        'generos' => ['Lo-fi', 'Chillhop'],
        'descricao' => 'Beats calmos para estudar, ler mangá ou revisitar cenas marcantes de anime.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=500&q=80',
        'links' => [
            ['label' => 'Spotify', 'url' => 'https://open.spotify.com/'],
        ],
    ],
    [
        'id' => 7,
        'nome' => 'Kenta Vox',
        'estilo' => 'Rock / Eletrônico',
        'generos' => ['Rock', 'Eletrônico'],
        'descricao' => 'Mistura vocais potentes e sintetizadores para trilhas com cara de torneio e rivalidade.',
        'independente' => false,
        'foto' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80',
        'links' => [
            ['label' => 'Spotify', 'url' => 'https://open.spotify.com/'],
        ],
    ],
    [
        'id' => 8,
        'nome' => 'Mika Aozora',
        'estilo' => 'Orquestral / Game Music',
        'generos' => ['Orquestral', 'Game Music'],
        'descricao' => 'Arranjos cinematográficos inspirados em RPGs, aventuras e mundos fantásticos.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=500&q=80',
        'links' => [
            ['label' => 'Spotify', 'url' => 'https://open.spotify.com/'],
        ],
    ],
    [
        'id' => 9,
        'nome' => 'Pixel Ronin',
        'estilo' => 'Chiptune / Rock',
        'generos' => ['Chiptune', 'Rock'],
        'descricao' => 'Riffs rápidos e timbres retrô que lembram cartuchos, fliperamas e speedruns.',
        'independente' => true,
        'foto' => 'https://images.unsplash.com/photo-1504257432389-52343af06ae3?auto=format&fit=crop&w=500&q=80',
        'links' => [],
    ],
    [
        'id' => 10,
        'nome' => 'Aki Haru',
        'estilo' => 'J-pop / Pop Rock',
        'generos' => ['J-pop', 'Pop Rock'],
        'descricao' => 'Canções leves e emotivas com clima de ending de anime e histórias de amizade.',
        'independente' => false,
        'foto' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=500&q=80',
        'links' => [],
    ],
];
