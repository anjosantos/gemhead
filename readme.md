# gem[Working Title]: Web Application Platform for Buyers/Finders
This project is using Laravel web application framework for Tekton Tech Group.
All project details to follow.

- application is built using Laravel(PHP, Node.js, Composer)


---
# Software Prerequisites
The following software needs to be installed on any dev machine:
    
    
### Windows
1. Install [Composer](https://getcomposer.org/)
2. Install any text editor of your preference (Visual Studio Code)
3. Install [Node.js](https://nodejs.org/en/)
4. Install [Xampp](https://www.apachefriends.org/index.html) - for local setup
5. Install [Git](https://git-scm.com/downloads)
6. Install Git Bash (A unix bash compiled for Windows)

### Mac
1. Install [Composer](https://getcomposer.org/)
2. Install any text editor of your preference (Sublime)
3. Install [Node.js](https://nodejs.org/en/)
4. Install [Xampp](https://www.apachefriends.org/index.html) - for local setup (Can be MAMP, WAMP)
5. Install [Git](https://git-scm.com/downloads)

---
# Dev Workflow
1. Prerequisites of Git Cloning
    - [Generate your SSH Keys](https://help.github.com/articles/connecting-to-github-with-ssh/)
    - Register your SSH key to our Gitlab repo: anjosantos92/gem
    - Configure your local git settings:
        `git config --global user.name "<user name in Gitlab>"`
        `git config --global user.email "<email in Gitlab>"`


2. Clone the project(Non Database setup).
	- Open Git Bash/Terminal
    - Change Directory to xampp/htdocs: `cd xampp/htdocs`
	- Execute the following command: `git clone git@gitlab.com:anjosantos92/gem.git`
    - Change Directory to Root Project Folder `cd xampp/htdocs/gem`
    - Execute to install Node.js modules: `npm install`
    - Install Laravel through composer
    - Update hosts and httpd-vhosts.conf (Check under additional notes for instructions)
    - Add your own `.env` file
    - Link storage folder to public folder by executing this command in the project root: `php artisan storage:link`
    - Create your databse then run `php artisan migrate`
	- Run Xammp: Apache, MySQL(Optional)
    - Check in browser if Application is working (gem.test)

3. Creating your own Git branch management
    - Execute to create and switch to new working branch: `git checkout -b [name_of_your_new_branch]`
    - Execute to switch working branch: `git checkout [name_of_your_new_branch]`
    - Execute to view all local branches: `git branch`
    - Execute to fetch changes from remote branch: `git fetch [name_of_your_remote]`

4. Pushing to Remote
	- Go to Project Directory `cd xampp/htdocs/gem`
	- `git add . ` (Add all changes made)
	- Commit: `git commit -m "Comment Here"` (Commit All Chages to local Branch)
	- To push to remote from current branch, execute this line: `git push origin [name_of_your_new_branch]`

### Additional Notes:

1.a Configure hosts and httpd-vhosts.conf (Windows)
    - remember to edit by using Administrator mode with notepad/text editor
    - change `C:\Windows\System32\drivers\etc\hosts` (MAC: `sudo nano /etc/hosts`)
    - add line 
    ```
        127.0.0.1       gem.test
    ```
    - Additional step for MAC: Check if `Include etc/extra/httpd-vhosts.conf` is uncommented in file (`sudo nano /Applications/XAMPP/xamppfiles/etc/httpd.conf`)
    - change `C:\xampp\apache\conf\extra\httpd-vhosts.conf` (MAC: `sudo nano /Applications/XAMPP/etc/extra/httpd-vhosts.conf`)
    - add the ff lines:
    ```
        <VirtualHost *:80>
            DocumentRoot "C:/xampp/htdocs/gem/public"     (MAC: DocumentRoot "/Applications/XAMPP/xamppfiles/htdocs/gem/public")
            ServerName gem.test
        </VirtualHost>
    ```

1.b Configure hosts and httpd-vhosts.conf (Mac)
    - Edit `/Applications/XAMPP/xamppfiles/etc/httpd.conf` Make sure `Include etc/extra/httpd-vhosts.conf` is uncommented.
    - Edit `/etc/hosts` to add `127.0.0.1 gem.test`
    - Edit `/Applications/XAMPP/etc/extra/httpd-vhosts.conf` to put the following lines

    ```
        NameVirtualHost *:80

        <VirtualHost *:80>
            ServerAdmin webmaster@dummy-host.example.com
            DocumentRoot "/Applications/XAMPP/xamppfiles/htdocs"
            ServerName localhost
            ServerAlias www.localhost
        </VirtualHost>

        <VirtualHost *:80>
            ServerAdmin webmaster@dummy-host2.example.com
            DocumentRoot "/Applications/XAMPP/xamppfiles/htdocs/gem/public"
            ServerName gem.test
        </VirtualHost>
    ```

2. Creation of Laravel Controller/Models
    - execute `php artisan make:controller <Name>sController`
    - execute `php artisan make:model <Name> -m`

3. Building of SASS(CSS) and VUE(JS) files for Laravel Project 
    - OPTION 1: After changing any files in `/resources/assets/js` or `/resources/assets/css`, you should build that in order to reflect the changes. To build execute: `npm run dev` in the root project folder(/xampp/htdocs/gem)
    - OPTION 2: If you wish automatic building when changing any SASS and VUE files, you should execute `npm run watch` instead in the rood project folder(/xampp/htdocs/gem)

4. Running Email Jobs
    - run `php artisan queue:work` in project root
    - it will run jobs from the jobs database table
    - it should be ran by cronjob in production

5. Updating a table in the database
    - Update the batch column of the chosen migration(table) in migration table. You should update it to the highest batch number among the rest.
    - Then run `php artisan migrate:rollback`
    - Update the migration file.
    - Then run `php artisan migrate`

---
# Environments
For the backend APIs, there will be 3 environments: DEV, UAT and PROD
- `DEV`: for local testing
- `UAT`: for client testing
- `PROD`: for users


### Switching Environments
*to follow*


---
# Collaboration Workflow
*to follow*

---
# Guides
If you are unaware of certain tech, you can find basic information/commands in the guides below:
- Basics
    - [Git](http://rogerdudler.github.io/git-guide/)
        - useful commands:
            - check status: `git status`
            - check branches: `git branch`
            - create new branch and checkout(local): `git checkout -b [name]`
            - push branch on remote: `git push origin [name_of_new_branch]`
            - prune all stale remotes: `git remote prune origin`
            - stash current modified/untracked files: `git stash`
            - recover stash: `git stash apply --index`
    - [LaravelCollective](https://laravelcollective.com/docs/master/html)

            

---------

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel attempts to take the pain out of development by easing common tasks used in the majority of web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, yet powerful, providing tools needed for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of any modern web application framework, making it a breeze to get started learning the framework.

If you're not in the mood to read, [Laracasts](https://laracasts.com) contains over 1100 video tutorials on a range of topics including Laravel, modern PHP, unit testing, JavaScript, and more. Boost the skill level of yourself and your entire team by digging into our comprehensive video library.