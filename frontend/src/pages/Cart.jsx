import React from 'react';
import { Container, Row, Col, Table, Button } from 'react-bootstrap';
import { Link } from 'react-router-dom';
import { useCart } from '../context/CartContext';
import { useToast } from '../context/ToastContext';
import './Cart.css';

const Cart = () => {
  const { cartItems, cartTotal, removeFromCart, updateQuantity, clearCart } = useCart();
  const { showToast } = useToast();

  const IMAGE_BASE = import.meta.env.VITE_IMAGE_URL || 'http://localhost:8000';

  const handleUpdateQuantity = (id, quantity) => {
    updateQuantity(id, quantity);
    showToast('Cart updated', 'success');
  };

  const handleRemoveItem = (id) => {
    removeFromCart(id);
    showToast('Item removed from cart', 'success');
  };

  const handleClearCart = () => {
    clearCart();
    showToast('Cart cleared', 'warning');
  };

  if (cartItems.length === 0) {
    return (
      <div className="cart-page">
        <Container>
          <h1 className="cart-title">Shopping Cart</h1>
          <div className="empty-cart">
            <i className="fas fa-shopping-cart fa-4x"></i>
            <h3>Your cart is empty</h3>
            <Link to="/shop" className="btn-continue-shopping">Continue Shopping</Link>
          </div>
        </Container>
      </div>
    );
  }

  return (
    <div className="cart-page">
      <Container>
        <h1 className="cart-title">Shopping Cart</h1>
        
        <Row>
          <Col lg={8}>
            <Table responsive className="cart-table">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Price</th>
                  <th>Quantity</th>
                  <th>Total</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                {cartItems.map((item) => (
                  <tr key={item.id}>
                    <td className="product-cell">
                      <img 
                        src={item.image ? `${IMAGE_BASE}/${item.image}` : 'https://via.placeholder.com/80x80/f9f9f9/666666?text=No+Image'} 
                        alt={item.name}
                        className="cart-product-image"
                      />
                      <div>
                        <h6>{item.name}</h6>
                        <small>SKU: {item.sku}</small>
                      </div>
                    </td>
                    <td>€{item.price.toFixed(2)}</td>
                    <td>
                      <input 
                        type="number" 
                        min="1" 
                        value={item.quantity}
                        onChange={(e) => handleUpdateQuantity(item.id, parseInt(e.target.value))}
                        className="cart-quantity-input"
                      />
                    </td>
                    <td>€{(item.price * item.quantity).toFixed(2)}</td>
                    <td>
                      <button 
                        className="cart-remove-btn"
                        onClick={() => handleRemoveItem(item.id)}
                      >
                        ✕
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </Table>
            
            <div className="cart-actions">
              <Link to="/shop" className="btn-continue-shopping">Continue Shopping</Link>
              <button className="btn-clear-cart" onClick={handleClearCart}>Clear Cart</button>
            </div>
          </Col>
          
          <Col lg={4}>
            <div className="cart-summary">
              <h3>Order Summary</h3>
              <div className="summary-row">
                <span>Subtotal:</span>
                <span>€{cartTotal.toFixed(2)}</span>
              </div>
              <div className="summary-row">
                <span>Shipping:</span>
                <span>Calculated at checkout</span>
              </div>
              <div className="summary-row total">
                <span>Total:</span>
                <span>€{cartTotal.toFixed(2)}</span>
              </div>
              <Link to="/checkout">
                <button className="btn-checkout">Proceed to Checkout</button>
              </Link>
            </div>
          </Col>
        </Row>
      </Container>
    </div>
  );
};

export default Cart;