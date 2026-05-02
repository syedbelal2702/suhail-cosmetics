import React, { useEffect, useState } from 'react';
import { Container, Row, Col, Button, Table } from 'react-bootstrap';
import { useAuth } from '../context/AuthContext';
import { useNavigate } from 'react-router-dom';
import axios from 'axios';
import './Account.css';

const Account = () => {
  const { user, logout, isAuthenticated } = useAuth();
  const navigate = useNavigate();
  const [orders, setOrders] = useState([]);
  const [loading, setLoading] = useState(true);

  const API_BASE = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

  useEffect(() => {
    if (!isAuthenticated) {
      navigate('/login');
    } else {
      fetchOrders();
    }
  }, [isAuthenticated, navigate]);

  const fetchOrders = async () => {
    try {
      const response = await axios.get(`${API_BASE}/user/orders`);
      setOrders(response.data.data);
    } catch (error) {
      console.error('Error fetching orders:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleLogout = async () => {
    await logout();
    navigate('/');
  };

  if (!user) return null;

  return (
    <div className="account-page">
      <Container>
        <h1 className="account-title">My Account</h1>

        <Row>
          <Col md={4}>
            <div className="account-sidebar">
              <div className="user-info">
                <div className="user-avatar">
                  <i className="fas fa-user-circle fa-4x"></i>
                </div>
                <h3>{user.name}</h3>
                <p>{user.email}</p>
                {user.phone && <p>{user.phone}</p>}
              </div>
              <Button variant="danger" onClick={handleLogout} className="w-100">
                <i className="fas fa-sign-out-alt"></i> Logout
              </Button>
            </div>
          </Col>

          <Col md={8}>
            <div className="account-content">
              <h3>Order History</h3>
              
              {loading ? (
                <p>Loading orders...</p>
              ) : orders.length === 0 ? (
                <div className="no-orders">
                  <p>You haven't placed any orders yet.</p>
                  <Button onClick={() => navigate('/shop')}>Start Shopping</Button>
                </div>
              ) : (
                <Table responsive className="orders-table">
                  <thead>
                    <tr>
                      <th>Order #</th>
                      <th>Date</th>
                      <th>Total</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    {orders.map((order) => (
                      <tr key={order.id}>
                        <td>{order.order_number}</td>
                        <td>{new Date(order.created_at).toLocaleDateString()}</td>
                        <td>€{order.total.toFixed(2)}</td>
                        <td>
                          <span className={`status-badge status-${order.status}`}>
                            {order.status}
                          </span>
                        </td>
                        <td>
                          <Button 
                            size="sm" 
                            variant="info"
                            onClick={() => navigate(`/order/${order.id}`)}
                          >
                            View
                          </Button>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </Table>
              )}
            </div>
          </Col>
        </Row>
      </Container>
    </div>
  );
};

export default Account;