const fs = require('fs');
const path = require('path');
const express = require('express');
const bodyParser = require('body-parser');
const app = express();
const port = 3000;

app.use(bodyParser.json());
app.use(express.static('public'));

app.post('/submit-form', (req, res) => {
    const formData = req.body;
    console.log('Received form data:', formData);

    // Define the path where the JSON file will be saved
    const filePath = path.join(__dirname, 'formData.json');

    // Write the form data to the JSON file
    fs.writeFile(filePath, JSON.stringify(formData, null, 2), (err) => {
        if (err) {
            console.error('Error writing to JSON file:', err);
            res.status(500).send('Error saving form data.');
            return;
        }
        res.send('Form submitted successfully!');
    });
});

app.listen(port, () => {
    console.log(`Backend server is running at http://localhost:${port}/home.html`);
});
