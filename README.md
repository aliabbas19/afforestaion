# يلا نزرع (Let's Plant)

An Arabic website for tree-planting campaigns. Volunteers start or join a campaign in their city, donate trees and share photos of what they planted. A team project in plain PHP and MySQL.

![Home page](docs/home.jpg)

## What it does

- **Campaigns:** create one with a photo, a description, a city and an area, or join one that is already running
- **Volunteering:** pick a city and see its campaigns
- **Tree donations:** choose a city, a type of tree and a nursery. The site records the donation and takes no payment. The nurseries are sample data.
- **Community:** post a photo, comment, and like a post with "water drops". Members get 10 drops a day, and a like moves 10 drops to the owner of the post.
- **Map:** a Google Maps page for Karbala with two sample points, not yet connected to the campaigns
- Accounts with a profile photo, live counters on the home page, and a light and a dark mode

## Run it

You need PHP 8 and MySQL or MariaDB. XAMPP includes both.

```bash
git clone https://github.com/aliabbas19/afforestaion.git Atheer7
mysql -u root -e "CREATE DATABASE yalla_plant CHARACTER SET utf8mb4"
mysql -u root yalla_plant < Atheer7/yalla_plant.sql
php -S localhost:8000
```

Then open http://localhost:8000/Atheer7/homepage.php and create an account.

- Keep the folder name `Atheer7`. The styles load their pictures and font from that path.
- The database settings are in `db.php`. The default is user `root` with no password, as in XAMPP.
- The map needs your own Google Maps key in `mapy.html`.

## Before you host it

This is a learning project. Uploaded files are not checked on the server, so add that check before you put it online.

## Credits

Built by [iuuil](https://github.com/iuuil) and [Ali Abbas](https://github.com/aliabbas19). This repository is a fork of [iuuil/afforestaion](https://github.com/iuuil/afforestaion).
