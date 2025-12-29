//menu
var tombolMenu = $(".tombol-menu");
var menu = $("nav .menu ul");

function klikMenu() {
    tombolMenu.click(function () {
        menu.toggle();
    });
    menu.click(function () {
        menu.toggle();
    });
}

$(document).ready(function () {
    var width = $(window).width();
    if (width < 990) {
        klikMenu();
    }
})

//check lebar
$(window).resize(function () {
    var width = $(window).width();
    if (width > 989) {
        menu.css("display", "block");
        //display:block
    } else {
        menu.css("display", "none");
    }
    klikMenu();
});

//efek scroll 
$(document).ready(function () {
    var scroll_pos = 0;
    $(document).scroll(function () {
        scroll_pos = $(this).scrollTop();
        if (scroll_pos > 0) {
            $("nav").addClass("putih");
            $("nav img.hitam").show();
            $("nav img.putih").hide();
        } else {
            $("nav").removeClass("putih");
            $("nav img.hitam").hide();
            $("nav img.putih").show();
        }
    })
});

import React, { useState } from 'react';
import { BrowserRouter as Router, Route, Routes, Navigate } from 'react-router-dom';

// Komponen Login
function Login({ setIsAuthenticated }) {
    const [credentials, setCredentials] = useState({ username: '', password: '' });

    const handleSubmit = (e) => {
        e.preventDefault();
        
        // Validasi sederhana
        if (credentials.username && credentials.password) {
            setIsAuthenticated(true);
            localStorage.setItem('isLoggedIn', 'true');
            localStorage.setItem('username', credentials.username);
        }
    };

    return (
        <div>
            <h2>Login</h2>
            <form onSubmit={handleSubmit}>
                <input 
                    type="text" 
                    placeholder="Username"
                    value={credentials.username}
                    onChange={(e) => setCredentials({...credentials, username: e.target.value})}
                />
                <input 
                    type="password" 
                    placeholder="Password"
                    value={credentials.password}
                    onChange={(e) => setCredentials({...credentials, password: e.target.value})}
                />
                <button type="submit">Login</button>
            </form>
        </div>
    );
}

// Komponen Homepage
function Homepage() {
    const username = localStorage.getItem('username');
    
    return (
        <div>
            <h1>Halaman Utama</h1>
            <p>Selamat datang, {username}!</p>
        </div>
    );
}

// Komponen utama dengan routing
function App() {
    const [isAuthenticated, setIsAuthenticated] = useState(
        localStorage.getItem('isLoggedIn') === 'true'
    );

    return (
        <Router>
            <Routes>
                <Route 
                    path="/login" 
                    element={
                        !isAuthenticated ? 
                        <Login setIsAuthenticated={setIsAuthenticated} /> : 
                        <Navigate to="/" />
                    } 
                />
                <Route 
                    path="/" 
                    element={
                        isAuthenticated ? 
                        <Homepage /> : 
                        <Navigate to="/login" />
                    } 
                />
            </Routes>
        </Router>
    );
}

export default App;
