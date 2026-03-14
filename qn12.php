<!DOCTYPE html>
<html>
<head>
    <title>Movies List & Insert</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px;}
        table, th, td { border: 1px solid #333; }
        th, td { padding: 10px; text-align: left; }
        img { width: 80px; }
        input, button { padding: 8px; margin: 5px 0; width: 100%; }
        .form-container { max-width: 400px; margin-bottom: 20px; }
    </style>
</head>
<body>

<h2>Movies List</h2>

<div class="form-container">
    <h3>Add New Movie</h3>
    <label>Title:</label><input type="text" id="title">
    <label>Poster URL:</label><input type="text" id="poster">
    <label>Year:</label><input type="text" id="year">
    <label>Genre:</label><input type="text" id="genre">
    <label>Rating:</label><input type="text" id="rating">
    <label>Director:</label><input type="text" id="director">
    <label>Country:</label><input type="text" id="country">
    <label>Language:</label><input type="text" id="language">
    <label>Actors:</label><input type="text" id="actors">
    <button onclick="addMovie()">Add Movie</button>
</div>

<button onclick="loadMovies()">Load Movies</button>

<table id="moviesTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Poster</th>
            <th>Year</th>
            <th>Genre</th>
            <th>Rating</th>
            <th>Director</th>
            <th>Country</th>
            <th>Language</th>
            <th>Actors</th>
        </tr>
    </thead>
    <tbody>
        <!-- Movie data will appear here -->
    </tbody>
</table>

<script>
const apiUrl = "https://freetestapi.com/api/v1/movies";
const apiKey = "YOUR_API_KEY"; // Replace with your actual API key

// Load movies
function loadMovies() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", apiUrl, true);
    xhr.onreadystatechange = function(){
        if(xhr.readyState === 4 && xhr.status === 200){
            const data = JSON.parse(xhr.responseText);
            const tbody = document.querySelector("#moviesTable tbody");
            tbody.innerHTML = "";

            const movies = data.data || data;
            movies.forEach(movie => {
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${movie.id || ""}</td>
                    <td>${movie.title || ""}</td>
                    <td>${movie.poster ? '<img src="'+movie.poster+'">' : ""}</td>
                    <td>${movie.year || ""}</td>
                    <td>${movie.genre || ""}</td>
                    <td>${movie.rating || ""}</td>
                    <td>${movie.director || ""}</td>
                    <td>${movie.country || ""}</td>
                    <td>${movie.language || ""}</td>
                    <td>${movie.actors || ""}</td>
                `;
                tbody.appendChild(tr);
            });
        }
    };
    xhr.send();
}

// Add new movie
function addMovie() {
    const movieData = {
        title: document.getElementById("title").value,
        poster: document.getElementById("poster").value,
        year: document.getElementById("year").value,
        genre: document.getElementById("genre").value,
        rating: document.getElementById("rating").value,
        director: document.getElementById("director").value,
        country: document.getElementById("country").value,
        language: document.getElementById("language").value,
        actors: document.getElementById("actors").value
    };

    const xhr = new XMLHttpRequest();
    xhr.open("POST", apiUrl, true);
    xhr.setRequestHeader("Content-Type", "application/json");
    xhr.setRequestHeader("Authorization", `Bearer ${apiKey}`); // Required for free test API

    xhr.onreadystatechange = function() {
        if(xhr.readyState === 4){
            if(xhr.status === 201 || xhr.status === 200){
                alert("Movie added successfully!");
                loadMovies(); // refresh table
            } else {
                alert("Error adding movie. Check API key and data.");
            }
        }
    };

    xhr.send(JSON.stringify(movieData));
}
</script>

</body>
</html>
