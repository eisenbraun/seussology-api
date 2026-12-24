# Spec: Seussology v2.0
> Status: Updated (v2.0 branch) • Owner: Michael Eisenbraun • Last Updated: 2026-12-15

## 1. Summary

Sessology is an API for data related to stories written by Dr. Seuss. It will allow users to retrieve content related to books, stories, characters, and qoutes. An alpha version of the API has been previous created, updates are needed. 

Changes include splitting books into books and stories as some published books contained multiple stories. 


## 2. Goals
- ~~Update the project to Laravel 13~~
- ~~Disable caching for local development only~~
- ~~Create a stories table which will take some data from books~~ 
- ~~Updates the books table~~
- ~~Split the DatabaseSeeder across multiple files for easier mantenance~~
- ~~Update the returned json responses to include a status property and a data property if the status is 200~~
- ~~Replace the merge function in the QuotesController with a Laravel standard implementation~~
- ~~Add type declarations to all methods~~
- ~~Include proper exception handling where necessary~~
- ~~Update the seeded data~~
    - ~~Update books data to match the new schema~~
    - ~~Add data to the new stories table (use the same data as books)~~
- ~~Create a new frontend interface~~ 
    - ~~The interface home page:~~ 
        - ~~The home page should display a random book with the book cover, a list of characters (if available) and quotes using the API~~
        - ~~The home page should display the JSON data from the random book~~  
    - ~~The interface should include a documentation page:~~ 
        - ~~The documentation should adheres to the OpenAPI Specifications~~
        - ~~Provide JavaScript example of how to make request to the API~~ 
- ~~Create a full CRUD API that will simulate making changes to the data~~
    - ~~This feature would be for educational purposes only~~
    - ~~No actual data will be changed to the database~~
- ~~Bring back version 1 functionality for legacy purposes~~
    - ~~Version 1 still needs to be available with its own controllers, tables, migrations and seeders but will not be actively developed~~
    - ~~Create migration and seeders based on Version 1 (main branch) with v1 prefix to table names~~
        - ~~Characters were never fully implemented in version 1 so the characters table and associated pivot tables can be removed~~
    - ~~Version 1 will need a home page, the old one is fine, a link to the Version 1 home page should be added to version 2 home page~~
- Complete character data
    - Add character names and descriptions for each Dr. Seuss book and story
    - Add a character_story pivot table
    - List characters in publication order
    - For characters that appear in more than one book (e.g. Horton the Elephant) only list the character once. 
   
## 3. Tables

books
- id
- title
- title_sort
- year_published
- description
- book_cover (replaces image)

stories
- id
- title
- description
- book_id

## 4. Future
- Complete character data
