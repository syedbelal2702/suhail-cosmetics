import React, { useEffect, useState } from 'react';
import { Container, Row, Col, Form, InputGroup, Button, Nav } from 'react-bootstrap';
import { Cart, Search, House } from 'react-bootstrap-icons';
import { useNavigate } from 'react-router-dom';
import { getCategories } from '../../services/api';
import { useCart } from '../../context/CartContext';
import { useAuth } from '../../context/AuthContext';
import MobileMenu from '../common/MobileMenu';
import './Header.css';
import logo from '../../assets/logo.png';

const Header = () => {
  const navigate = useNavigate();
  const [categories, setCategories] = useState([]);
  const [loading, setLoading] = useState(true);
  const [searchTerm, setSearchTerm] = useState('');
  const { cartCount } = useCart();
  const { user, logout, isAuthenticated } = useAuth();

  useEffect(() => {
    fetchCategories();
  }, []);

  const fetchCategories = async () => {
    try {
      const response = await getCategories();
      setCategories(response.data.data);
      setLoading(false);
    } catch (error) {
      console.error('Error fetching categories:', error);
      setLoading(false);
    }
  };

  const handleSearch = (e) => {
    e.preventDefault();
    if (searchTerm.trim()) {
      navigate(`/search?q=${encodeURIComponent(searchTerm)}`);
      setSearchTerm('');
    }
  };

  const mainCategories = categories.filter(cat => cat.name !== 'Sale' && cat.status);
  const saleCategory = categories.find(cat => cat.name === 'Sale');

  if (loading) {
    return <div className="main-header">Loading...</div>;
  }

  return (
    <header>
      {/* Top Blue Header Bar */}
      <div className="top-blue-bar">
        <Container>
          <Row className="justify-content-end align-items-center">
            <Col xs="auto" className="d-flex gap-3">
              {isAuthenticated ? (
                <>
                  <span className="user-greeting">Hello, {user?.name}</span>
                  <a href="/account" className="signin-link">My Account</a>
                  <button onClick={logout} className="logout-btn">Logout</button>
                </>
              ) : (
                <>
                  <a href="/login" className="signin-link">Login</a>
                  <a href="/register" className="signin-link">Register</a>
                </>
              )}
            </Col>
          </Row>
        </Container>
      </div>

      {/* Second Header with Logo, Search, Cart */}
      <div className="main-header">
        <Container>
          <Row className="align-items-center">
            {/* Mobile: Hamburger on left, Logo centered */}
            <Col xs={2} className="mobile-hamburger-col">
              <MobileMenu categories={categories} />
            </Col>
            
            <Col xs={8} md={3} className="logo-col">
              <a href="/" className="logo-link">
                <img src={logo} alt="Suhail Cosmetics" className="logo-image" />
              </a>
            </Col>
            
            <Col xs={2} md={9} className="search-cart-col">
              <div className="search-cart-wrapper">
                <div className="search-wrapper desktop-search">
                  <form onSubmit={handleSearch} className="search-form-header">
                    <InputGroup>
                      <Form.Control
                        type="text"
                        placeholder="Search entire store here..."
                        value={searchTerm}
                        onChange={(e) => setSearchTerm(e.target.value)}
                        className="search-input"
                      />
                      <Button type="submit" variant="outline-secondary" className="search-button">
                        <Search size={18} />
                      </Button>
                    </InputGroup>
                  </form>
                </div>
                <div className="cart-wrapper">
                  <a href="/cart" className="cart-icon-link">
                    <Cart size={24} />
                    {cartCount > 0 && (
                      <span className="cart-count">{cartCount}</span>
                    )}
                  </a>
                </div>
              </div>
            </Col>
          </Row>
        </Container>
      </div>

      {/* Third Header - Navigation Menu with Purple Background (Desktop only) */}
      <div className="navigation-bar desktop-nav">
        <Container>
          <div className="navigation-wrapper">
            <Nav className="navigation-menu-left">
              <Nav.Link href="/" className="nav-item home-icon">
                <House size={18} />
              </Nav.Link>

              {mainCategories.map((category, index) => (
                <Nav.Link 
                  key={index} 
                  href={category.name === 'Brands' ? '/brands' : `/category/${category.slug}`} 
                  className="nav-item"
                >
                  {category.name}
                </Nav.Link>
              ))}
            </Nav>

            {saleCategory && (
              <div className="sale-right">
                <Nav.Link href={`/category/${saleCategory.slug}`} className="sale-nav-item-right">
                  SALE
                </Nav.Link>
              </div>
            )}
          </div>
        </Container>
      </div>
    </header>
  );
};

export default Header;