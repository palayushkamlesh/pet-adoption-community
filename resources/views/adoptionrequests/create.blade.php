<!DOCTYPE html>
<html>
<head>
<title>Adoption Request Form</title>
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css" integrity="sha384-5sAR7xN1Nv6T6+dT2mhtzEpVJvfS3NScPQTrOxhwjIuvcA67KV2R5Jz6kr4abQsz" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
<style>
html, body {
min-height: 100%;
padding: 0;
margin: 0;
font-family: Roboto, Arial, sans-serif;
font-size: 14px;
color: #666;
}
h1 {
margin: 0 0 20px;
font-weight: 400;
color: #1c87c9;
}
p {
margin: 0 0 5px;
}
.main-block {
display: flex;
flex-direction: column;
justify-content: center;
align-items: center;
min-height: 100vh;
background: #1c87c9;
}
form {
padding: 25px;
margin: 25px;
box-shadow: 0 2px 5px #f5f5f5; 
background: #f5f5f5; 
}
.fas {
margin: 25px 10px 0;
font-size: 72px;
color: #fff;
}
.fa-dog, .fa-paw, .fa-heart {
transform: rotate(-10deg);
}
input, textarea, select {
width: calc(100% - 18px);
padding: 8px;
margin-bottom: 20px;
border: 1px solid #1c87c9;
outline: none;
}
input::placeholder {
color: #666;
}
button {
width: 100%;
padding: 10px;
border: none;
background: #1c87c9; 
font-size: 16px;
font-weight: 400;
color: #fff;
}
button:hover {
background: #2371a0;
} 
@media (min-width: 568px) {
.main-block {
flex-direction: row;
}
.left-part, form {
width: 50%;
}
.fa-dog {
margin-top: 0;
margin-left: 20%;
}
.fa-paw {
margin-top: -10%;
margin-left: 65%;
}
.fa-heart {
margin-top: 2%;
margin-left: 28%;
}
}
</style>
</head>
<body>
<div class="main-block">
<div class="left-part">
<i class="fas fa-dog"></i>
<i class="fas fa-paw"></i>
<i class="fas fa-heart"></i>
</div>
<form action="{{ route('adoptionrequests-store') }}" method="POST">
    @csrf
    <h1>Adoption Request Form</h1>
    <div class="info">
        <input type="hidden" name="pet_id" value="{{ $pets->id }}">
        <h2>Adopting: {{ $pets->name }}</h2>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone_number" placeholder="Phone Number" required>
        <input type="text" name="address" placeholder="Address" required>
        <p>Are you single or with family?</p>
        <select name="family_status" required>
            <option value="Single">Single</option>
            <option value="With Family">With Family</option>
        </select>
        <p>What will you feed your dog?</p>
        <input type="text" name="dog_food" placeholder="Specify food or diet" required>
        <p>Accommodation Type</p>
        <select name="accommodation_type" required>
            <option value="House">House</option>
            <option value="Apartment">Apartment</option>
            <option value="Farm">Farm</option>
        </select>
        <p>My House Is:</p>
        <select name="house_ownership">
            <option value="Owned">Owned</option>
            <option value="Rented">Rented</option>
        </select>
        <p>Do you currently have any pet(s) at home?</p>
        <select name="has_pets" required>
            <option value="1">Yes</option>
            <option value="0">No</option>
        </select>
        <p>Would you like us to fix an appointment for you to meet the pet?</p>
        <select name="appointment_needed" required>
            <option value="1">Yes</option>
            <option value="0">No</option>
        </select>
    </div>
    <button type="submit">Submit</button>
</form>
</div>
</body>
</html>
