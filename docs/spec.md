# Spec: Seussology v2.0
> Status: Implemented (v2.0 branch) • Owner: Michael Eisenbraun • Last Updated: 2026-12-13

## 1. Summary

Sessology is an API for data related to stories written by Dr. Seuss. It will allow users to retrieve content related to books, stories, characters, and qoutes. An alpha version of the API has been previous created, updates are needed. 

Changes include splitting books into books and stories as some published books contained multiple stories. 


## 2. Goals
- Update the project to Laravel 13
- Disable caching for local development only
- Create a stories table which will take some data from books 
- Updates the books table
- Split the DatabaseSeeder across multiple files for easier mantenance
- Update the returned json responses to include a status property and a data property if the status is 200
- Replace the merge function in the QuotesController with a Laravel standard implementation
- Add type declarations to all methods
- Include proper exception handling where necessary
- Update the seeded data
    - Update books data to match the new schema
    - Add data to the new stories table (use the same data as books)
   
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
- Create a new frontend interface that directly uses the API
- Create a full CRUD API that will simulate making changes to the data