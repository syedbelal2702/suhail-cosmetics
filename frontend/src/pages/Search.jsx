import React, { useEffect, useState } from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import { useLocation, useNavigate } from 'react-router-dom';
import axios from 'axios';
import './Search.css';

const Search = () => {
  const location = useLocation();
  const navigate = useNavigate();
  const queryParams = new URLSearchParams(location.search);
  const searchQuery = queryParams.get('q') || '';
  
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);

  const API_BASE = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';
  const IMAGE_BASE = import.meta.env.VITE_IMAGE_URL || 'http://localhost:8000';

  useEffect(() => {
    if (searchQuery) {
      fetchSearchResults();
    } else {
      setLoading(false);
    }
  }, [searchQuery]);

  const fetchSearchResults = async () => {
    setLoading(true);
    try {
      const response = await axios.get(`${API_BASE}/products?search=${searchQuery}`);
      setProducts(response.data.data);
      setLoading(false);
    } catch (error) {
      console.error('Error searching products:', error);
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <div className="search-page">
        <Container>
          <div className="search-header">
            <h1>Search Results</h1>
          </div>
          <div className="text-center py-5">
            <div className="spinner-border text-primary" role="status">
              <span className="visually-hidden">Loading...</span>
            </div>
          </div>
        </Container>
      </div>
    );
  }

  return (
    <div className="search-page">
      <Container>
        <div className="search-header">
          <h1>Search Results for "{searchQuery}"</h1>
        </div>

        {products.length === 0 ? (
          <div className="no-results">
            <i className="fas fa-search"></i>
            <h3>No products found</h3>
            <p>We couldn't find any products matching "{searchQuery}"</p>
            <button onClick={() => navigate('/shop')} className="browse-all-btn">
              Browse All Products
            </button>
          </div>
        ) : (
          <>
            <div className="results-count">
              Found {products.length} product(s)
            </div>
            <Row>
              {products.map((product) => (
                <Col md={4} lg={3} key={product.id} className="mb-4">
                  <div className="product-card">
                    <div className="product-image">
                      {product.primary_image ? (
                        <img 
                          src={`${IMAGE_BASE}/${product.primary_image.image_path}`} 
                          alt={product.name}
                        />
                      ) : (
                        <img 
                          src="https://via.placeholder.com/300x300/f9f9f9/666666?text=No+Image" 
                          alt={product.name}
                        />
                      )}
                    </div>
                    <div className="product-info">
                      <h3 className="product-name">{product.name}</h3>
                      <p className="product-brand">{product.brand?.name}</p>
                      <p className="product-price">€{product.price}</p>
                      <button 
                        className="btn-view" 
                        onClick={() => navigate(`/product/${product.id}`)}
                      >
                        View Details
                      </button>
                    </div>
                  </div>
                </Col>
              ))}
            </Row>
          </>
        )}
      </Container>
    </div>
  );
};

export default Search;