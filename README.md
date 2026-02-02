# SED Wordpress Latest Posts

Plugin WordPress para exibir os posts mais recentes com layout responsivo e slider no mobile.

## Requisitos

- WordPress 5.0 ou superior
- PHP 7.4 ou superior

## Instalacao

1. Copie a pasta `sed-wp-latest-posts` para `wp-content/plugins/`
2. Ative o plugin no painel WordPress em **Plugins > Plugins Instalados**

## Uso do Shortcode

### Basico

```
[sed_wp_latest_posts]
```

Exibe os 5 posts mais recentes.

### Parametros Disponiveis

| Parametro | Tipo | Padrao | Descricao |
|-----------|------|--------|-----------|
| `limit` | int | 5 | Numero de posts a exibir (1-50) |
| `category` | string | vazio | Slugs de categorias separados por virgula |
| `ids` | string | vazio | IDs de posts separados por virgula |

### Exemplos

```
// Exibir 10 posts
[sed_wp_latest_posts limit="10"]

// Filtrar por categoria
[sed_wp_latest_posts limit="8" category="noticias"]

// Multiplas categorias
[sed_wp_latest_posts limit="6" category="noticias,dicas,tutoriais"]

// Exibir posts especificos por ID (mantem a ordem)
[sed_wp_latest_posts ids="42,15,98,23"]

// Combinar IDs com limite
[sed_wp_latest_posts ids="42,15,98,23,55,67" limit="4"]
```

**Nota:** O parametro `ids` tem prioridade sobre `category`. Se ambos forem informados, apenas `ids` sera considerado.

## Comportamento Responsivo

### Desktop (> 768px)
- Layout em grid com 2 colunas
- Coluna esquerda: 1 card grande (post mais recente)
- Coluna direita: 4 cards pequenos empilhados
- Setas de navegacao ocultas

### Tablet (769px - 992px)
- Layout em coluna unica
- Todos os cards empilhados verticalmente

### Mobile (<= 768px)
- Slider Swiper ativado
- 1 post por slide
- Setas de navegacao visiveis
- Botao "Leia mais" visivel em todos os cards

## Personalizacao de Templates

Para customizar o template, copie o arquivo do plugin para seu tema:

```
De: wp-content/plugins/sed-wp-latest-posts/templates/slider-latest-posts.php
Para: wp-content/themes/seu-tema/sed-latest-posts/slider-latest-posts.php
```

O plugin buscara templates na seguinte ordem:
1. Tema filho: `/seu-tema-filho/sed-latest-posts/`
2. Tema pai: `/seu-tema/sed-latest-posts/`
3. Plugin: `/sed-wp-latest-posts/templates/`

## Personalizacao de Estilos

### Variaveis CSS

O plugin utiliza variaveis CSS que podem ser sobrescritas:

```css
:root {
    --wte-primary: #00c7e4;      /* Cor primaria */
    --wte-dark-bg: #1b4264;      /* Fundo escuro */
    --wte-text-dark: #1b4264;    /* Texto escuro */
    --wte-text-gray: #6b7280;    /* Texto cinza */
    --wte-white: #ffffff;        /* Branco */
    --wte-border-radius: 8px;    /* Borda arredondada */
    --wte-transition: all 0.3s ease; /* Transicao */
}
```

### Classes CSS Principais

| Classe | Descricao |
|--------|-----------|
| `.wte-latest-posts-wrapper` | Container principal |
| `.wte-latest-posts-swiper` | Container do Swiper |
| `.wte-latest-posts-slide-large` | Slide do card grande |
| `.wte-latest-posts-slide-small` | Slide dos cards pequenos |
| `.wte-blog-card-large` | Card grande |
| `.wte-blog-card-small` | Card pequeno |
| `.wte-blog-card-image` | Imagem do card grande |
| `.wte-blog-card-image-small` | Imagem do card pequeno |
| `.wte-blog-card-title` | Titulo do card grande |
| `.wte-blog-card-title-small` | Titulo do card pequeno |
| `.wte-blog-card-button` | Botao "Leia mais" |
| `.wte-latest-posts-nav` | Setas de navegacao |

## Estrutura de Arquivos

```
sed-wp-latest-posts/
├── sed-wp-latest-posts.php              # Arquivo principal
├── README.md                            # Este arquivo
├── includes/
│   ├── class-sed-latest-posts-main.php          # Classe principal
│   ├── class-sed-latest-posts-shortcodes.php    # Handler do shortcode
│   └── class-sed-latest-posts-template-loader.php  # Template loader
├── templates/
│   └── slider-latest-posts.php          # Template do slider
└── assets/
    ├── css/
    │   ├── swiper-bundle.min.css        # Swiper v11.0.0
    │   ├── slider-base.css              # Estilos base
    │   └── slider-latest-posts.css      # Estilos do slider
    └── js/
        ├── swiper-bundle.min.js         # Swiper v11.0.0
        └── sed-latest-posts-init.js     # Inicializacao JS
```

## Dependencias

- [Swiper](https://swiperjs.com/) v11.0.0 - Biblioteca de slider (incluida no plugin)
- [Poppins](https://fonts.google.com/specimen/Poppins) - Fonte Google (carregada via CSS)

## Changelog

### 1.0.0
- Versao inicial
- Shortcode `[sed_wp_latest_posts]`
- Layout responsivo (grid desktop / slider mobile)
- Suporte a filtro por categoria e IDs
- Sistema de template override

## Licenca

GPL v2 or later
