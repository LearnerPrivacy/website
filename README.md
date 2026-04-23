# LearnerPrivacy.org

Static PHP site with Markdown articles. Film noir theme (from lp-dream).

## Run locally

    php -S localhost:8000 router.php

For MAMP at `http://localhost:8888/LearnerPrivacy/`: the site auto-detects the base path. If `.htaccess` rewrites fail, ensure `RewriteBase /LearnerPrivacy/` matches your path.

Then open http://localhost:8000

## Add an article

1. Create `articles/slug.md` with YAML front matter:
   ```markdown
   ---
   title: "Article Title"
   cover: /img/default3.jpg
   author: "drchuck"
   ---
   
   Your content in **Markdown**...
   ```
2. Add the slug to the `$order` array in `includes/functions.php` (optional, for home page order)

## Dependencies

    composer install

Uses [Parsedown](https://github.com/erusev/parsedown) for Markdown. Apache `.htaccess` enables clean URLs (`/about` not `index.php?q=about`).


References
----------

https://gohugo.io/hosting-and-deployment/hosting-on-github/

https://help.github.com/en/github/working-with-github-pages/managing-a-custom-domain-for-your-github-pages-site

https://www.zamzar.com/convert/png-to-ico/

Thanks
------

https://g1eny0ung.site/

https://github.com/g1eny0ung/blog

https://themes.gohugo.io/hugo-theme-dream/

https://github.com/g1eny0ung/hugo-theme-dream

https://g1eny0ung.site/hugo-theme-dream/


https://www.pexels.com/

https://www.pexels.com/@matheusnatan
https://www.pexels.com/@george-desipris
https://www.pexels.com/@pawel-l-435199
https://www.pexels.com/@michaela-87369
https://www.pexels.com/@jero-belarmino-365380
https://www.pexels.com/@joao-cabral-1723948
https://www.pexels.com/@lennart-wittstock-94105


