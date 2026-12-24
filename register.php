
<?php include("header.html"); ?>

<body>

<div class="register-page">

    <div class="services-heading">
        <h1>Event Registration</h1>
        <p>Register Your Special Event With Event Hub</p>
    </div>
    <form action="connect.php" method="post">
        <fieldset>
            <h2>Customer Details</h2>
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Phone Number</label>
            <input type="tel" name="phone" required>

            <label>Email</label>
            <input type="email" name="email" required>
            <label>Address</label>
            <input type="text" name="address" required>
        </fieldset>
        <fieldset>
            <h2>Event Details</h2>
            <label>Event Type</label>
            <select name="event" required>
                <option value="">Select Event</option>
                <option>Wedding</option>
                <option>Birthday</option>
                <option>Corporate Event</option>
                <option>College Event</option>
                <option>Political Event</option>
                <option>Private Party</option>
                <option>Specific Event</option>
            </select>

            <label>Duration</label>
            <select name="duration" required>
                <option value="">Select Duration</option>
                <option>1 Day</option>
                <option>2 Days</option>
                <option>3 Days</option>
                <option>More than 3 Days</option>
            </select>

            <label>Event Date</label>
            <input type="date" name="date" required>

            <label>Number of People</label>
            <input type="number" name="people" min="1" required>

            <label>Event Location</label>
            <input type="text" name="location" required>

            <label>City</label>
            <select name="city" required>
                <option value="">Select City</option>
                <option>Chennai</option>
                <option>Coimbatore</option>
                <option>Madurai</option>
                <option>Trichy</option>
                <option>pudukottai</option>
                <option>tanjavur</option>
                <option>perambalur</option>
                <option>Other</option>
            </select>
        </fieldset>

        <input type="submit" value="REGISTER">

    </form>

</div>

</body>
<?php include("footer.html"); ?>
