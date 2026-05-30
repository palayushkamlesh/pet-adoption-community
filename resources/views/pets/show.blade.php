<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Adopt a Pet</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    /* Large Dog Image Section */
    .large-dog-image {
      background: url('https://www.example.com/large-dog-image.jpg') no-repeat center center;
      background-size: cover;
      height: 400px;
    }

    /* Banner Section */
    .banner {
      background-color: rgba(0, 0, 0, 0.6);
      color: white;
      height: 100px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 36px;
      font-weight: bold;
    }

    /* Section Content */
    .content {
      text-align: center;
      margin: 20px 0;
    }

    .content h2 {
      font-size: 24px;
      margin-bottom: 20px;
    }

    .content p {
      font-size: 18px;
      color: #777;
    }

    /* Pet Cards Grid */
    .pet-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      grid-gap: 20px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }

    .pet-card {
      background-color: #f5f5f5;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    .pet-card img {
      width: 100%;
      height: auto;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .pet-card h3 {
      margin: 0 0 10px 0;
      font-size: 22px;
      color: #333;
    }

    .pet-card button {
      background-color: #ff5722;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    .pet-card button:hover {
      background-color: #e64a19;
    }
  </style>
</head>
<body>

  <!-- Large Dog Image Section -->
  <div class="large-dog-image"></div>

  <!-- Banner Section -->
  <div class="banner">
    Adopt a Pet
  </div>

  <!-- Content Section -->
  <div class="content">
    <h2>Bring Home Happiness!</h2>
    <p>Adopting abandoned or rescued dogs and cats can be one of the most rewarding experiences in life.</p>
  </div>

  <!-- Pet Cards Grid Section -->
  <div class="pet-grid">
    <!-- Pet Card 1 -->
    <div class="pet-card">
      <img src="https://www.example.com/dog1.jpg" alt="Dog 1">
      <h3>Dog 1</h3>
      <button>Adopt</button>
    </div>
    <!-- Pet Card 2 -->
    <div class="pet-card">
      <img src="https://www.example.com/dog2.jpg" alt="Dog 2">
      <h3>Dog 2</h3>
      <button>Adopt</button>
    </div>
    <!-- Pet Card 3 -->
    <div class="pet-card">
      <img src="https://www.example.com/dog3.jpg" alt="Dog 3">
      <h3>Dog 3</h3>
      <button>Adopt</button>
    </div>
    <!-- Pet Card 4 -->
    <div class="pet-card">
      <img src="https://www.example.com/dog4.jpg" alt="Dog 4">
      <h3>Dog 4</h3>
      <button>Adopt</button>
    </div>
    <!-- Add more pet cards as needed -->
  </div>

</body>
</html>
