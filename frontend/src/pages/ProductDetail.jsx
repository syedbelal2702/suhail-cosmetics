import React, { useEffect, useState } from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import { useParams } from 'react-router-dom';
import { getProduct } from '../services/api';
import { useCart } from '../context/CartContext';
import { useToast } from '../context/ToastContext';
import './ProductDetail.css';

const ProductDetail = () => {
  const { id } = useParams();
  const [product, setProduct] = useState(null);
  const [loading, setLoading] = useState(true);
  const [quantity, setQuantity] = useState(1);
  const { addToCart } = useCart();
  const { showToast } = useToast();

  const IMAGE_BASE = import.meta.env.VITE_IMAGE_URL || 'http://localhost:8000';

  useEffect(() => {
    fetchProduct();
  }, [id]);

  const fetchProduct = async () => {
    try {
      const response = await getProduct(id);
      setProduct(response.data.data);
      setLoading(false);
    } catch (error) {
      console.error('Error fetching product:', error);
      setLoading(false);
    }
  };

  const handleAddToCart = () => {
    addToCart(product, quantity);
    showToast(`${product.name} added to cart!`, 'success');
  };

  if (loading) {
    return (
      <Container className="text-center py-5">
        <h3>Loading product details...</h3>
      </Container>
    );
  }

  if (!product) {
    return (
      <Container className="text-center py-5">
        <h3>Product not found</h3>
      </Container>
    );
  }

  return (
    <div className="product-detail-page">
      <Container>
        {/* Breadcrumb */}
        <div className="breadcrumb">
          <a href="/">Home</a> / <a href="/shop">Shop</a> / <span>{product.name}</span>
        </div>

        <Row>
          {/* Product Image */}
          <Col md={6}>
            <div className="product-detail-image">
              {product.primary_image ? (
                <img 
                  src={`${IMAGE_BASE}/${product.primary_image.image_path}`} 
                  alt={product.name}
                />
              ) : (
                <img 
                  src="https://via.placeholder.com/500x500/f9f9f9/666666?text=No+Image" 
                  alt={product.name}
                />
              )}
            </div>
          </Col>

          {/* Product Info */}
          <Col md={6}>
            <div className="product-detail-info">
              <h1 className="product-detail-name">{product.name}</h1>
              <p className="product-detail-brand">Brand: {product.brand?.name}</p>
              <p className="product-detail-price">€{product.price}</p>
              
              {/* Stock Status */}
              <div className="product-stock-status">
                {product.stock > 0 ? (
                  product.stock <= 10 ? (
                    <span className="stock-status low-stock">
                      <i className="fas fa-exclamation-triangle"></i> Only {product.stock} left in stock!
                    </span>
                  ) : (
                    <span className="stock-status in-stock">
                      <i className="fas fa-check-circle"></i> In Stock
                    </span>
                  )
                ) : (
                  <span className="stock-status out-of-stock">
                    <i className="fas fa-times-circle"></i> Out of Stock
                  </span>
                )}
              </div>
              
              <div className="product-detail-meta">
                <p><strong>SKU:</strong> {product.sku}</p>
                <p><strong>EAN:</strong> {product.ean || 'N/A'}</p>
                <p><strong>Stock:</strong> {product.stock > 0 ? `${product.stock} units` : 'Out of stock'}</p>
                <p><strong>Minimum Order:</strong> {product.min_order_quantity} units</p>
                <p><strong>Category:</strong> {product.category?.name}</p>
                <p><strong>Product Line:</strong> {product.product_line?.name || 'N/A'}</p>
                <p><strong>Audience:</strong> {product.audience?.name || 'All'}</p>
              </div>

              <div className="product-detail-description">
                <h4>Description</h4>
                <p>{product.description || 'No description available.'}</p>
              </div>

              <div className="product-actions">
                <input 
                  type="number" 
                  min="1" 
                  max={product.stock}
                  value={quantity}
                  onChange={(e) => setQuantity(parseInt(e.target.value))}
                  className="quantity-input" 
                  disabled={product.stock === 0}
                />
                <button 
                  className="add-to-cart-btn" 
                  onClick={handleAddToCart}
                  disabled={product.stock === 0}
                  style={{ opacity: product.stock === 0 ? 0.6 : 1, cursor: product.stock === 0 ? 'not-allowed' : 'pointer' }}
                >
                  {product.stock === 0 ? 'Out of Stock' : 'Add to Cart'}
                </button>
              </div>
            </div>
          </Col>
        </Row>
      </Container>
    </div>
  );
};

export default ProductDetail;