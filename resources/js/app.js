import './bootstrap';

// Import React and ReactDOM
import React from 'react';
import ReactDOM from 'react-dom';

// Import Dashboard Components
import WorthMonitoringDashboard from './components/dashboard/WorthMonitoringDashboard';
import RiskMonitoringDashboard from './components/dashboard/RiskMonitoringDashboard';

// Make components available globally
window.React = React;
window.ReactDOM = ReactDOM;
window.WorthMonitoringDashboard = WorthMonitoringDashboard;
window.RiskMonitoringDashboard = RiskMonitoringDashboard;
