<div align="center">
<a href="https://akariwill.github.io/pln/">
  <img src="https://github.com/akariwill/Otaku/blob/main/assets/images/akari.jpg" alt="logo" width="180" style="border-radius: 50%;"/>
</a>
</div>

# SIPERAN

## System Requirements

Ensure your system meets the following requirements:

*   PHP >= 8.1
*   Composer
*   Node.js & npm
*   MySQL

## Installation Guide

Follow the steps below to set up the project in your local environment:

1.  **Clone the Repository**:
    ```bash
    git clone https://github.com/username/siperan-pln.git 
    cd siperan-pln
    ```

2.  **Install PHP Dependencies**:
    ```bash
    composer install
    ```

3.  **Install JavaScript Dependencies**:
    ```bash
    npm install
    ```

4.  **Environment Configuration**:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    Open the `.env` file and configure your database connection (e.g., `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

5.  **Database Migration & Seeding**:
    This will create the database tables and populate initial data (including superadmin user and roles).
    ```bash
    php artisan migrate --seed
    ```

6.  ****:
    
    ```bash
    php artisan storage:link
    ```

6.  **Compile Frontend Assets**:
    ```bash
    npm run dev
    ```
    For production, use `npm run build`.

7.  **Run Development Server**:
    ```bash
    php artisan serve
    ```

The application will be available at `http://127.0.0.1:8000`.

## Usage

After installation, you can log in as a Superadmin with the following credentials:

*   **Email**: `superadmin@example.com`
*   **Password**: `password`

Explore the proposal workflow, from creating new proposals, verifying them, to managing contracts and event reports. Notifications will appear in real-time for every status change.

## License

This project is licensed under the MIT License - see the [LICENSE.md](LICENSE.md) file for details.

## Contact

Thank You for passing by!!
If you have any questions or feedback, please reach out to us at [contact@akariwill.id](mailto:mwildjrs23@gmail.com?subject=[pln]%20-%20Your%20Subject).
<br>
or you can DM me on Discord `wildanjr_` or Instagram `akariwill`. (just contact me on one of these account)

## Contributing

Feel free to contribute to this project by submitting pull requests or opening issues in the repository.

---
