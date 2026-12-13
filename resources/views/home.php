<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Seussology API</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.2.0/styles/vs.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.2.0/styles/base16/onedark.min.css">

  <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.2.0/highlight.min.js"></script>

  <style>
      .container-fluid {
          padding-top: 1.5rem;
      }
      pre code.hljs {
          line-height: 1.4;
          padding: .75rem 1.5rem;
          margin: 0;
          border-radius: 6px;
          overflow: auto;
      }
  </style>
</head>
<body>
  <main id="app" class="container">
    <div class="row">
      <div class="col-8 mt-5">
        <h1 class="display-3 d-flex align-items-start">Seussology API <span class="badge bg-success ms-1" style="font-size: 1rem;">Alpha</span></h1>
        <p>The Seussology API is a RESTful web service to obtain information about books written by Theodore Geisel, better known as Dr. Seuss.</p>
        <p>This API is currently in alpha. Functionality and data is still being added.</p>

        <h2 class="display-4">Routes</h2>
        <p>At this time, only GET methods are supported.</p>
        <ul class="list-unstyled">
          <li>GET <a href="/api/v2/books">/api/v2/books</a></li>
          <li>GET <a href="/api/v2/books/1">/api/v2/books/1</a></li>
          <!-- <li>GET <a href="/api/v2/books/1/characters">/api/v2/books/1/characters</a></li> -->
          <li>GET <a href="/api/v2/books/1/quotes">/api/v2/books/1/quotes</a></li>
          <!-- <li>GET <a href="/api/v2/characters">/api/v2/characters</a></li>
          <li>GET <a href="/api/v2/characters/1">/api/v2/characters/1</a></li>
          <li>GET <a href="/api/v2/characters/1/books">/api/v2/characters/1/books</a></li> -->
          <li>GET <a href="/api/v2/quotes">/api/v2/quotes</a></li>
          <li>GET <a href="/api/v2/quotes/1">/api/v2/quotes/1</a></li>
          <li>GET <a href="/api/v2/quotes/random/10">/api/v2/quotes/random/10</a></li>
        </ul>

        <h2 class="display-4">Usage</h2>
        <p>Retrieve all the books using fetch</p>
<pre><code class="javascript">
fetch('https://seussology.info/api/v2/books')
  .then(response => response.json())
  .then(json => console.log(json))

</code>
</pre>

        <p>Retrieve a book by the book's ID using fetch</p>
<pre><code class="javascript">
fetch('https://seussology.info/api/v2/books/1')
  .then(response => response.json())
  .then(json => console.log(json))

</code>
</pre>

        <footer class="mt-5">
          <p>
          <small>API by <a href="https://michaeleisenbraun.com/" target="_blank">Michael Eisenbraun</a><br>
          This site is not endorsed by or affiliated with Penguin Random House.</small>
          </p>
        </footer>
      </div>
    </div>
  </main>

  <script>
        hljs.highlightAll();
    </script>
</body>
</html>
