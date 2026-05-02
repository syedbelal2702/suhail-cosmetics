import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import Header from './components/layout/Header';
import Footer from './components/layout/Footer';
import HeroSlider from './components/home/HeroSlider';
import TwoColumnImages from './components/home/TwoColumnImages';
import BrandSlider from './components/home/BrandSlider';
import Brands from './pages/Brands';
import Shipping from './pages/Shipping';
import Payment from './pages/Payment';
import Terms from './pages/Terms';
import Disclaimer from './pages/Disclaimer';
import Privacy from './pages/Privacy';
import About from './pages/About';
import Location from './pages/Location';
import Shop from './pages/Shop';
import ProductDetail from './pages/ProductDetail';
import Cart from './pages/Cart';
import Checkout from './pages/Checkout';
import OrderConfirmation from './pages/OrderConfirmation';
import Login from './pages/Login';
import Register from './pages/Register';
import Account from './pages/Account';
import './App.css';
import Search from './pages/Search';

function App() {
  return (
    <Router>
      <div className="App">
        <Header />
        <main>
          <Routes>
            {/* Homepage */}
            <Route path="/" element={
              <>
                <HeroSlider />
                <TwoColumnImages />
                <BrandSlider />
              </>
            } />
            
            {/* Static Pages */}
            <Route path="/brands" element={<Brands />} />
            <Route path="/shipping" element={<Shipping />} />
            <Route path="/payment" element={<Payment />} />
            <Route path="/terms" element={<Terms />} />
            <Route path="/disclaimer" element={<Disclaimer />} />
            <Route path="/privacy" element={<Privacy />} />
            <Route path="/about" element={<About />} />
            <Route path="/location" element={<Location />} />
            
            {/* Auth Pages */}
            <Route path="/login" element={<Login />} />
            <Route path="/register" element={<Register />} />
            <Route path="/account" element={<Account />} />
            
            {/* Shop & Product Routes */}
            <Route path="/shop" element={<Shop />} />
            <Route path="/category/:categorySlug" element={<Shop />} />
            <Route path="/product/:id" element={<ProductDetail />} />
            <Route path="/cart" element={<Cart />} />
            <Route path="/checkout" element={<Checkout />} />
            <Route path="/order-confirmation/:orderNumber" element={<OrderConfirmation />} />


            <Route path="/search" element={<Search />} />
          </Routes>
        </main>
        <Footer />
      </div>
    </Router>
  );
}

export default App;