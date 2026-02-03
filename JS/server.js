const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');
const path = require('path');
const fs = require('fs'); // Importamos esto para comprobar si la carpeta existe

const app = express();
app.use(cors());
app.use(express.json());

// --- ZONA DE DIAGNÓSTICO DE IMÁGENES ---
// 1. Definimos la ruta donde creemos que están las fotos
const rutaImagenes = path.join(__dirname, '../Imagenes');

// 4. Configuramos la ruta estática
app.use('/imagenes', express.static(rutaImagenes));


// --- RESTO DE TU SERVIDOR (BASE DE DATOS Y RUTAS) ---
const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'tienda'
});

db.connect(err => {
    if (err) console.error('Error DB:', err);
    else console.log('✅ Conectado a MySQL');
});

app.get('/usuarios', (req, res) => {
    db.query('SELECT * FROM usuarios', (err, results) => res.json(err ? [] : results));
});

app.get('/productos', (req, res) => {
    db.query('SELECT * FROM productos', (err, results) => res.json(err ? [] : results));
});

app.post('/checkout', (req, res) => {
    const { usuario_id, pedidos } = req.body;
    if (!pedidos || pedidos.length === 0) return res.status(400).send("Carrito vacío");

    let errores = [];
    let procesados = 0;

    pedidos.forEach(item => {
        db.query('SELECT stock FROM productos WHERE id = ?', [item.producto_id], (err, results) => {
            if (err || results.length === 0 || results[0].stock < item.cantidad) {
                errores.push(`Problema con producto ID ${item.producto_id}`);
                checkFin();
            } else {
                db.query('UPDATE productos SET stock = stock - ? WHERE id = ?', [item.cantidad, item.producto_id], (err) => {
                    if (!err) {
                        db.query('INSERT INTO pedidos (usuario_id, producto_id, cantidad, total, fecha, estado) VALUES (?, ?, ?, ?, NOW(), "pendiente")', 
                        [usuario_id, item.producto_id, item.cantidad, item.total], () => checkFin());
                    } else checkFin();
                });
            }
        });
    });

    function checkFin() {
        procesados++;
        if (procesados === pedidos.length) res.json({ mensaje: "Proceso finalizado" });
    }
});

// Nueva ruta para deudas (que te faltaba antes)
app.get('/deudas', (req, res) => {
    const sql = `SELECT p.id, u.nombre AS cliente, prod.nombre AS producto, p.cantidad, p.total, p.estado 
                 FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id JOIN productos prod ON p.producto_id = prod.id 
                 WHERE p.estado = 'pendiente'`;
    db.query(sql, (err, results) => res.json(err ? [] : results));
});
// ... código anterior ...

// RUTA PARA MARCAR UN PEDIDO COMO PAGADO
app.put('/pedidos/:id/pagar', (req, res) => {
    const idPedido = req.params.id;
    const sql = 'UPDATE pedidos SET estado = "pagado" WHERE id = ?';
    
    db.query(sql, [idPedido], (err, result) => {
        if (err) {
            console.error(err);
            res.status(500).send('Error al actualizar el pedido');
        } else {
            res.send('Pedido actualizado a pagado');
        }
    });
});
// ... app.listen ...
app.listen(3000, () => console.log('Servidor corriendo en http://localhost:3000'));