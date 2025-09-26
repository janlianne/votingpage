<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Council Election 2025</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: auto;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #a00;
      margin-bottom: 20px;
    }

    .position {
      margin-bottom: 30px;
    }

    .position h3 {
      margin-bottom: 10px;
      color: #900;
    }

    .cards {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
    }

    .card {
      border: 2px solid #ccc;
      border-radius: 8px;
      overflow: hidden;
      text-align: center;
      cursor: pointer;
      width: 180px;
      transition: 0.3s;
      background: #fafafa;
    }

 .card img {
  display: block;
  margin: 0 auto;
  width: 180px;
  height: 200px;
  object-fit: cover;
  object-position: center;
}


    .card h4 {
      margin: 10px 0 5px;
    }

    .card p {
      margin: 0 0 10px;
      font-size: 14px;
      color: #555;
    }

    .card.selected {
      border-color: #d00;
      background: #fee;
    }

    .card.disabled {
      opacity: 0.5;
      pointer-events: none;
    }

    button {
      display: block;
      margin: 20px auto;
      padding: 12px 30px;
      background: #b00;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #900;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Student Council Election 2025</h2>

    <!-- President -->
    <div class="position" data-position="president">
      <h3>President (Select only one)</h3>
      <div class="cards">
        <div class="card">
          <img src="images/image.png" alt="Candidate" />
          <h4>Robles, Johanna</h4>
          <p>AKBAYAN Partylist</p>
        </div>
        <div class="card">
          <img src="images/sta.jpg" alt="Candidate" />
          <h4>Sevilleja, Stacey</h4>
          <p>MASIGA Partylist</p>
        </div>
        <div class="card">
          <img src="images/image copy.png" alt="Candidate" />
          <h4>Catacutan, Sheena</h4>
          <p>SMART Partylist</p>
        </div>
      </div>
    </div>

    <!-- Vice President -->
    <div class="position" data-position="vp">
      <h3>Vice President (Select only one)</h3>
      <div class="cards">
        <div class="card">
          <img src="images/image copy 2.png" alt="Candidate" />
          <h4>Santos, Maria</h4>
          <p>UNITY Partylist</p>
        </div>
        <div class="card">
          <img src="images/image copy 3.png" alt="Candidate" />
          <h4>Mendoza, Kris</h4>
          <p>AKSYON Partylist</p>
        </div>
        <div class="card">
          <img src="images/image copy 4.png" alt="Candidate" />
          <h4>Cruz, Juan</h4>
          <p>PROGRESS Partylist</p>
        </div>
      </div>
    </div>

    <!-- Secretary -->
    <div class="position" data-position="secretary">
      <h3>Secretary (Select only one)</h3>
      <div class="cards">
        <div class="card">
          <img src="images/image copy 5.png" alt="Candidate" />
          <h4>Luna, Alex</h4>
          <p>MASA Partylist</p>
        </div>
        <div class="card">
          <img src="images/image copy.png" alt="Candidate" />
          <h4>Mendoza, Kris</h4>
          <p>AKSYON Partylist</p>
        </div>
        <div class="card">
          <img src="images/sta.jpg" alt="Candidate" />
          <h4>Torres, Bea</h4>
          <p>KABATAAN Partylist</p>
        </div>
      </div>
    </div>

    <!-- Auditor -->
    <div class="position" data-position="auditor">
      <h3>Auditor (Select only one)</h3>
      <div class="cards">
        <div class="card">
          <img src="images/image copy 2.png" alt="Candidate" />
          <h4>De Leon, Mark</h4>
          <p>UNITY Partylist</p>
        </div>
        <div class="card">
          <img src="images/image copy 4.png" alt="Candidate" />
          <h4>Rivera, Anna</h4>
          <p>AKSYON Partylist</p>
        </div>
        <div class="card">
          <img src="images/image copy.png" alt="Candidate" />
          <h4>Garcia, Leo</h4>
          <p>KABATAAN Partylist</p>
        </div>
      </div>
    </div>

    <!-- Mass Media -->
    <div class="position" data-position="media">
      <h3>Mass Media (Select only one)</h3>
      <div class="cards">
        <div class="card">
          <img src="images/image.png" alt="Candidate" />
          <h4>Valdez, Kim</h4>
          <p>MASA Partylist</p>
        </div>
        <div class="card">
          <img src="images/image copy 2.png" alt="Candidate" />
          <h4>Soriano, Paul</h4>
          <p>UNITY Partylist</p>
        </div>
        <div class="card">
          <img src="images/image copy 5.png" alt="Candidate" />
          <h4>Dela Cruz, Faith</h4>
          <p>SMART Partylist</p>
        </div>
      </div>
    </div>

    <button id="submitBtn">Submit</button>
  </div>

  <script>
    document.querySelectorAll(".position").forEach(position => {
      const cards = position.querySelectorAll(".card");

      cards.forEach(card => {
        card.addEventListener("click", () => {
          // Remove all states
          cards.forEach(c => {
            c.classList.remove("selected", "disabled");
          });

          // Set the clicked one as selected
          card.classList.add("selected");

          // Disable all the rest
          cards.forEach(c => {
            if (c !== card) {
              c.classList.add("disabled");
            }
          });
        });
      });
    });

    document.getElementById("submitBtn").addEventListener("click", () => {
      let valid = true;
      document.querySelectorAll(".position").forEach(pos => {
        if (!pos.querySelector(".card.selected")) {
          valid = false;
        }
      });
      if (valid) {
        alert("Vote submitted successfully!");
      } else {
        alert("Please select one candidate for each position.");
      }
    });
    document.getElementById("submitBtn").addEventListener("click", () => {
    let valid = true;
    let selections = {};

    document.querySelectorAll(".position").forEach(pos => {
      const selected = pos.querySelector(".card.selected");
      if (!selected) {
        valid = false;
      } else {
        const positionName = pos.getAttribute("data-position");
        const candidateName = selected.querySelector("h4").innerText;
        const party = selected.querySelector("p").innerText;
        selections[positionName] = { candidateName, party };
      }
    });

    if (valid) {
      // Create form dynamically
      const form = document.createElement("form");
      form.method = "POST";
      form.action = "review.php";

      for (let key in selections) {
        const inputName = document.createElement("input");
        inputName.type = "hidden";
        inputName.name = key + "_name";
        inputName.value = selections[key].candidateName;
        form.appendChild(inputName);

        const inputParty = document.createElement("input");
        inputParty.type = "hidden";
        inputParty.name = key + "_party";
        inputParty.value = selections[key].party;
        form.appendChild(inputParty);
      }

      document.body.appendChild(form);
      form.submit();
    } else {
      alert("Please select one candidate for each position.");
    }
  });
  </script>
</body>
</html>
