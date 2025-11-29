const express = require('express');
const app = express();
const port = 3000;

app.use(express.json());
app.use((req, res, next) => {
    res.header('Access-Control-Allow-Origin', '*');
    res.header('Access-Control-Allow-Methods', 'GET, POST, PUT, OPTIONS');
    res.header('Access-Control-Allow-Headers', 'Content-Type');
    if (req.method === 'OPTIONS') {
        res.sendStatus(200);
    } else {
        next();
    }
});

// GET /modules/{moduleId}/status
app.get('/modules/:moduleId/status', (req, res) => {
    const moduleId = parseInt(req.params.moduleId);

    const response = {
        module_id: moduleId,
        is_open: Math.random() > 0.5,
        updated_at: new Date().toISOString().replace(/\.\d{3}/, '')
    };

    res.json(response);
});

// POST /modules/{moduleId}/toggle
app.post('/modules/:moduleId/toggle', (req, res) => {
    const moduleId = parseInt(req.params.moduleId);
    const { is_open } = req.body;

    const response = {
        module_id: moduleId,
        is_open: is_open !== undefined ? is_open : Math.random() > 0.5,
        updated_at: new Date().toISOString().replace(/\.\d{3}/, '')
    };

    res.json(response);
});

app.listen(port, '0.0.0.0', () => {
    console.log(`Gates API listening at http://0.0.0.0:${port}`);
});