#!/usr/bin/env node

/**
 * Kashmir Junction WebSocket Server
 * Handles real-time notifications for admin panel
 */

const WebSocket = require('ws');
const fs = require('fs');
const path = require('path');

// Configuration
const PORT = process.env.WEBSOCKET_PORT || 8080;
const NOTIFICATIONS_FILE = path.join(__dirname, 'notifications.json');

// Create WebSocket server
const wss = new WebSocket.Server({ 
    port: PORT,
    clientTracking: true
});

console.log(`🔗 Kashmir Junction WebSocket Server running on port ${PORT}`);

// Store connected clients
const clients = new Set();

// Handle new connections
wss.on('connection', function connection(ws, request) {
    console.log('🔌 New admin client connected');
    clients.add(ws);
    
    // Send welcome message
    ws.send(JSON.stringify({
        type: 'connection',
        message: 'Connected to Kashmir Junction WebSocket server',
        timestamp: new Date().toISOString()
    }));
    
    // Handle messages from clients
    ws.on('message', function incoming(data) {
        try {
            const message = JSON.parse(data);
            console.log('📨 Received message:', message);
            
            // Handle different message types
            switch (message.type) {
                case 'ping':
                    ws.send(JSON.stringify({ type: 'pong', timestamp: new Date().toISOString() }));
                    break;
                    
                case 'admin_login':
                    console.log('👤 Admin logged in:', message.admin);
                    break;
                    
                default:
                    console.log('❓ Unknown message type:', message.type);
            }
        } catch (error) {
            console.error('❌ Error parsing message:', error);
        }
    });
    
    // Handle client disconnect
    ws.on('close', function close() {
        console.log('🔌 Admin client disconnected');
        clients.delete(ws);
    });
    
    // Handle errors
    ws.on('error', function error(err) {
        console.error('❌ WebSocket error:', err);
        clients.delete(ws);
    });
});

// Broadcast message to all connected clients
function broadcast(message) {
    const data = JSON.stringify(message);
    
    clients.forEach(client => {
        if (client.readyState === WebSocket.OPEN) {
            client.send(data);
        }
    });
    
    console.log('📡 Broadcasted message to', clients.size, 'clients');
}

// Watch for new notifications from PHP application
function watchNotifications() {
    let lastSize = 0;
    
    setInterval(() => {
        if (fs.existsSync(NOTIFICATIONS_FILE)) {
            const stats = fs.statSync(NOTIFICATIONS_FILE);
            
            if (stats.size > lastSize) {
                try {
                    const content = fs.readFileSync(NOTIFICATIONS_FILE, 'utf8');
                    const lines = content.trim().split('\n');
                    
                    // Get new lines since last check
                    const newLines = lines.slice(Math.floor(lastSize / 50)); // Rough estimate
                    
                    newLines.forEach(line => {
                        if (line.trim()) {
                            try {
                                const notification = JSON.parse(line);
                                broadcast({
                                    type: 'notification',
                                    data: notification,
                                    timestamp: new Date().toISOString()
                                });
                            } catch (e) {
                                console.error('❌ Error parsing notification:', e);
                            }
                        }
                    });
                    
                    lastSize = stats.size;
                } catch (error) {
                    console.error('❌ Error reading notifications file:', error);
                }
            }
        }
    }, 1000); // Check every second
}

// Start watching for notifications
watchNotifications();

// Send periodic heartbeat
setInterval(() => {
    broadcast({
        type: 'heartbeat',
        timestamp: new Date().toISOString(),
        connectedClients: clients.size
    });
}, 30000); // Every 30 seconds

// Simulate some demo notifications for testing
function sendDemoNotifications() {
    const demoNotifications = [
        {
            type: 'new_booking',
            title: 'New Booking Received',
            message: 'Spring Blossom Kashmir package booked by John Doe',
            icon: 'calendar-plus',
            priority: 'high'
        },
        {
            type: 'contact_form',
            title: 'Contact Form Submitted',
            message: 'New inquiry about custom packages',
            icon: 'envelope',
            priority: 'medium'
        },
        {
            type: 'review_posted',
            title: 'New Review Posted',
            message: '5-star review for Luxury Kashmir Experience',
            icon: 'star',
            priority: 'low'
        }
    ];
    
    let index = 0;
    setInterval(() => {
        if (clients.size > 0) {
            const notification = demoNotifications[index % demoNotifications.length];
            broadcast({
                type: 'notification',
                data: {
                    ...notification,
                    id: Date.now() + Math.random(),
                    timestamp: new Date().toISOString()
                }
            });
            index++;
        }
    }, 45000); // Every 45 seconds
}

// Start demo notifications after 10 seconds
setTimeout(sendDemoNotifications, 10000);

// Handle process termination
process.on('SIGTERM', () => {
    console.log('🛑 WebSocket server shutting down...');
    wss.close(() => {
        console.log('✅ WebSocket server stopped');
        process.exit(0);
    });
});

process.on('SIGINT', () => {
    console.log('\n🛑 WebSocket server shutting down...');
    wss.close(() => {
        console.log('✅ WebSocket server stopped');
        process.exit(0);
    });
});

// Export for testing purposes
module.exports = { wss, broadcast };