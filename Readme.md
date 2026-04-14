# PHP & MySQL Testing Environment

This repository contains a Dockerized PHP application linked to a MySQL 8.0 database.
It is intended for the dev team to use for local integration tests.
## Prerequisites
* [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running.
* Git installed.
## How to Run
1. **Clone the repository:**
   ```bash
   git clone <YOUR_GITHUB_REPO_URL>
   cd <YOUR_FOLDER_NAME>
2. **Launch the containers:**
    ```bash
    docker-compose up -d --build
3. **Access the app:**
    ```bash
    Go to http://localhost:8080
4. **Vendor:**  
   ```bash
   The vendor folder can contain thousands of small files, making your repository unnecessarily heavy and slow to clone.
   Add it manually.
   PHP: composer install
## Commands
* Stop: **docker-compose stop**
* Remove: **docker-compose down**
* View logs:** docker-compose logs -f**