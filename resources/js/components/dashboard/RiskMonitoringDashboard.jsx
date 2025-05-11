import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { 
    Card, CardContent, Grid, Typography, 
    Button, FormControl, InputLabel, 
    Select, MenuItem, TextField, Box, 
    CircularProgress, Alert, Tab, Tabs,
    Table, TableBody, TableCell, TableContainer,
    TableHead, TableRow, Paper
} from '@mui/material';
import { LocalizationProvider, DatePicker } from '@mui/x-date-pickers';
import { AdapterDateFns } from '@mui/x-date-pickers/AdapterDateFns';
import { format, subMonths } from 'date-fns';
import {
    BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip,
    Legend, ResponsiveContainer, LineChart, Line
} from 'recharts';

const RiskMonitoringDashboard = () => {
    // State for filters
    const [filters, setFilters] = useState({
        organizationId: '',
        therapistId: '',
        riskType: '',
        riskLevel: '',
        startDate: subMonths(new Date(), 3),
        endDate: new Date(),
        activeOnly: true
    });

    // State for dashboard data
    const [dashboardData, setDashboardData] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [currentTab, setCurrentTab] = useState(0);

    // State for filter options
    const [organizations, setOrganizations] = useState([]);
    const [therapists, setTherapists] = useState([]);
    const [riskTypes, setRiskTypes] = useState([
        { value: 'self_harm', label: 'Self Harm' },
        { value: 'suicide', label: 'Suicide' },
        { value: 'substance', label: 'Substance Use' },
        { value: 'emotional', label: 'Emotional Distress' },
        { value: 'overall', label: 'Overall' }
    ]);
    const [riskLevels, setRiskLevels] = useState([
        { value: 'low', label: 'Low' },
        { value: 'moderate', label: 'Moderate' },
        { value: 'high', label: 'High' },
        { value: 'critical', label: 'Critical' }
    ]);

    // Fetch dashboard data
    const fetchDashboardData = async () => {
        setLoading(true);
        setError(null);

        try {
            // Format dates for API
            const formattedStartDate = format(filters.startDate, 'yyyy-MM-dd');
            const formattedEndDate = format(filters.endDate, 'yyyy-MM-dd');

            const response = await axios.get('/api/v1/dashboard/risk', {
                params: {
                    organization_id: filters.organizationId || undefined,
                    therapist_id: filters.therapistId || undefined,
                    risk_type: filters.riskType || undefined,
                    risk_level: filters.riskLevel || undefined,
                    start_date: formattedStartDate,
                    end_date: formattedEndDate,
                    active_only: filters.activeOnly
                }
            });

            setDashboardData(response.data.data);
        } catch (err) {
            console.error('Error fetching dashboard data:', err);
            setError('Failed to load dashboard data. Please try again.');
        } finally {
            setLoading(false);
        }
    };

    // Fetch organizations and therapists for filter options
    const fetchFilterOptions = async () => {
        try {
            // Fetch organizations
            const orgResponse = await axios.get('/api/v1/organizations');
            setOrganizations(orgResponse.data.data || []);

            // Fetch therapists
            const therapistResponse = await axios.get('/api/v1/therapists');
            setTherapists(therapistResponse.data.data || []);
        } catch (err) {
            console.error('Error fetching filter options:', err);
        }
    };

    // Handle filter changes
    const handleFilterChange = (field, value) => {
        setFilters(prevFilters => ({
            ...prevFilters,
            [field]: value
        }));
    };

    // Apply filters
    const applyFilters = () => {
        fetchDashboardData();
    };

    // Reset filters
    const resetFilters = () => {
        setFilters({
            organizationId: '',
            therapistId: '',
            riskType: '',
            riskLevel: '',
            startDate: subMonths(new Date(), 3),
            endDate: new Date(),
            activeOnly: true
        });
    };

    // Handle tab change
    const handleTabChange = (event, newValue) => {
        setCurrentTab(newValue);
    };

    // Initial data fetch
    useEffect(() => {
        fetchFilterOptions();
        fetchDashboardData();
    }, []);

    // Get risk level color
    const getRiskLevelColor = (level) => {
        switch (level) {
            case 'low':
                return '#4caf50'; // Green
            case 'moderate':
                return '#ff9800'; // Orange
            case 'high':
                return '#f44336'; // Red
            case 'critical':
                return '#9c27b0'; // Purple
            default:
                return '#757575'; // Grey
        }
    };

    // Render loading state
    if (loading && !dashboardData) {
        return (
            <Box sx={{ display: 'flex', justifyContent: 'center', mt: 4 }}>
                <CircularProgress />
            </Box>
        );
    }

    return (
        <div className="risk-monitoring-dashboard">
            <Typography variant="h4" sx={{ mb: 3 }}>
                Risk Monitoring Dashboard
            </Typography>

            {/* Filter Panel */}
            <Card sx={{ mb: 4 }}>
                <CardContent>
                    <Typography variant="h6" sx={{ mb: 2 }}>
                        Filters
                    </Typography>
                    <Grid container spacing={2}>
                        <Grid item xs={12} sm={6} md={3}>
                            <FormControl fullWidth>
                                <InputLabel>Organization</InputLabel>
                                <Select
                                    value={filters.organizationId}
                                    label="Organization"
                                    onChange={(e) => handleFilterChange('organizationId', e.target.value)}
                                >
                                    <MenuItem value="">All Organizations</MenuItem>
                                    {organizations.map(org => (
                                        <MenuItem key={org.id} value={org.id}>
                                            {org.name}
                                        </MenuItem>
                                    ))}
                                </Select>
                            </FormControl>
                        </Grid>
                        <Grid item xs={12} sm={6} md={3}>
                            <FormControl fullWidth>
                                <InputLabel>Therapist</InputLabel>
                                <Select
                                    value={filters.therapistId}
                                    label="Therapist"
                                    onChange={(e) => handleFilterChange('therapistId', e.target.value)}
                                >
                                    <MenuItem value="">All Therapists</MenuItem>
                                    {therapists.map(therapist => (
                                        <MenuItem key={therapist.id} value={therapist.id}>
                                            {therapist.name}
                                        </MenuItem>
                                    ))}
                                </Select>
                            </FormControl>
                        </Grid>
                        <Grid item xs={12} sm={6} md={3}>
                            <FormControl fullWidth>
                                <InputLabel>Risk Type</InputLabel>
                                <Select
                                    value={filters.riskType}
                                    label="Risk Type"
                                    onChange={(e) => handleFilterChange('riskType', e.target.value)}
                                >
                                    <MenuItem value="">All Risk Types</MenuItem>
                                    {riskTypes.map(type => (
                                        <MenuItem key={type.value} value={type.value}>
                                            {type.label}
                                        </MenuItem>
                                    ))}
                                </Select>
                            </FormControl>
                        </Grid>
                        <Grid item xs={12} sm={6} md={3}>
                            <FormControl fullWidth>
                                <InputLabel>Risk Level</InputLabel>
                                <Select
                                    value={filters.riskLevel}
                                    label="Risk Level"
                                    onChange={(e) => handleFilterChange('riskLevel', e.target.value)}
                                >
                                    <MenuItem value="">All Risk Levels</MenuItem>
                                    {riskLevels.map(level => (
                                        <MenuItem key={level.value} value={level.value}>
                                            {level.label}
                                        </MenuItem>
                                    ))}
                                </Select>
                            </FormControl>
                        </Grid>
                        <Grid item xs={12} sm={6} md={3}>
                            <LocalizationProvider dateAdapter={AdapterDateFns}>
                                <DatePicker
                                    label="Start Date"
                                    value={filters.startDate}
                                    onChange={(date) => handleFilterChange('startDate', date)}
                                    renderInput={(params) => <TextField {...params} fullWidth />}
                                />
                            </LocalizationProvider>
                        </Grid>
                        <Grid item xs={12} sm={6} md={3}>
                            <LocalizationProvider dateAdapter={AdapterDateFns}>
                                <DatePicker
                                    label="End Date"
                                    value={filters.endDate}
                                    onChange={(date) => handleFilterChange('endDate', date)}
                                    renderInput={(params) => <TextField {...params} fullWidth />}
                                />
                            </LocalizationProvider>
                        </Grid>
                        <Grid item xs={12} sm={12} md={6}>
                            <Box sx={{ display: 'flex', gap: 2, mt: 1 }}>
                                <Button 
                                    variant="contained" 
                                    color="primary" 
                                    onClick={applyFilters}
                                    fullWidth
                                >
                                    Apply Filters
                                </Button>
                                <Button 
                                    variant="outlined" 
                                    onClick={resetFilters}
                                    fullWidth
                                >
                                    Reset
                                </Button>
                            </Box>
                        </Grid>
                    </Grid>
                </CardContent>
            </Card>

            {/* Error Message */}
            {error && (
                <Alert severity="error" sx={{ mb: 3 }}>
                    {error}
                </Alert>
            )}

            {!loading && dashboardData && (
                <>
                    {/* Summary Cards */}
                    <Grid container spacing={3} sx={{ mb: 4 }}>
                        <Grid item xs={12} sm={6} md={4}>
                            <Card>
                                <CardContent>
                                    <Typography variant="h6" gutterBottom>
                                        High Risk Clients
                                    </Typography>
                                    <Typography variant="h3" color="primary">
                                        {dashboardData.high_risk_clients.length}
                                    </Typography>
                                </CardContent>
                            </Card>
                        </Grid>
                        <Grid item xs={12} sm={6} md={4}>
                            <Card>
                                <CardContent>
                                    <Typography variant="h6" gutterBottom>
                                        Critical Risk Assessments
                                    </Typography>
                                    <Typography variant="h3" color="error">
                                        {dashboardData.critical_risk_assessments.length}
                                    </Typography>
                                </CardContent>
                            </Card>
                        </Grid>
                        <Grid item xs={12} sm={6} md={4}>
                            <Card>
                                <CardContent>
                                    <Typography variant="h6" gutterBottom>
                                        Recent Alerts
                                    </Typography>
                                    <Typography variant="h3" color="warning.main">
                                        {dashboardData.recent_alerts.length}
                                    </Typography>
                                </CardContent>
                            </Card>
                        </Grid>
                    </Grid>

                    {/* Dashboard Tabs */}
                    <Box sx={{ mb: 2 }}>
                        <Tabs value={currentTab} onChange={handleTabChange} centered>
                            <Tab label="Overview" />
                            <Tab label="High Risk Clients" />
                            <Tab label="Critical Assessments" />
                            <Tab label="Recent Alerts" />
                            <Tab label="Risk Distribution" />
                            <Tab label="Risk Trends" />
                        </Tabs>
                    </Box>
                    
                    {/* Tab Panels */}
                    
                    {/* Overview Tab */}
                    {currentTab === 0 && (
                        <Box>
                            <Grid container spacing={3}>
                                {/* Risk Distribution Chart */}
                                <Grid item xs={12} md={6}>
                                    <Card>
                                        <CardContent>
                                            <Typography variant="h6" gutterBottom>
                                                Risk Distribution
                                            </Typography>
                                            <Box sx={{ height: 300 }}>
                                                <ResponsiveContainer width="100%" height="100%">
                                                    <BarChart
                                                        data={dashboardData.risk_distribution.map(item => ({
                                                            name: item.risk_type_label,
                                                            ...item.levels.reduce((acc, level) => {
                                                                acc[level.risk_level_label] = level.count;
                                                                return acc;
                                                            }, {})
                                                        }))}
                                                    >
                                                        <CartesianGrid strokeDasharray="3 3" />
                                                        <XAxis dataKey="name" />
                                                        <YAxis />
                                                        <Tooltip />
                                                        <Legend />
                                                        {riskLevels.map(level => (
                                                            <Bar
                                                                key={level.value}
                                                                dataKey={level.label}
                                                                fill={getRiskLevelColor(level.value)}
                                                            />
                                                        ))}
                                                    </BarChart>
                                                </ResponsiveContainer>
                                            </Box>
                                        </CardContent>
                                    </Card>
                                </Grid>

                                {/* Risk Trends Chart */}
                                <Grid item xs={12} md={6}>
                                    <Card>
                                        <CardContent>
                                            <Typography variant="h6" gutterBottom>
                                                Risk Trends
                                            </Typography>
                                            <Box sx={{ height: 300 }}>
                                                <ResponsiveContainer width="100%" height="100%">
                                                    <LineChart>
                                                        <CartesianGrid strokeDasharray="3 3" />
                                                        <XAxis 
                                                            dataKey="date" 
                                                            type="category" 
                                                        />
                                                        <YAxis />
                                                        <Tooltip />
                                                        <Legend />
                                                        {dashboardData.risk_trends.map((trend, index) => (
                                                            <Line
                                                                key={trend.risk_type}
                                                                type="monotone"
                                                                data={trend.data_points}
                                                                dataKey="average_severity"
                                                                name={trend.risk_type_label}
                                                                stroke={index === 0 ? '#8884d8' : 
                                                                        index === 1 ? '#82ca9d' : 
                                                                        index === 2 ? '#ffc658' : 
                                                                        index === 3 ? '#ff8042' : '#a4de6c'}
                                                            />
                                                        ))}
                                                    </LineChart>
                                                </ResponsiveContainer>
                                            </Box>
                                        </CardContent>
                                    </Card>
                                </Grid>

                                {/* High Risk Clients */}
                                <Grid item xs={12}>
                                    <Card>
                                        <CardContent>
                                            <Typography variant="h6" gutterBottom>
                                                High Risk Clients
                                            </Typography>
                                            <TableContainer component={Paper}>
                                                <Table>
                                                    <TableHead>
                                                        <TableRow>
                                                            <TableCell>Client Name</TableCell>
                                                            <TableCell>Highest Risk</TableCell>
                                                            <TableCell>Risk Type</TableCell>
                                                            <TableCell>Last Assessment</TableCell>
                                                            <TableCell>Actions</TableCell>
                                                        </TableRow>
                                                    </TableHead>
                                                    <TableBody>
                                                        {dashboardData.high_risk_clients.slice(0, 5).map(client => (
                                                            <TableRow key={client.id}>
                                                                <TableCell>{client.name}</TableCell>
                                                                <TableCell>
                                                                    <Box sx={{
                                                                        display: 'inline-block',
                                                                        color: 'white',
                                                                        bgcolor: getRiskLevelColor(client.highest_risk_level),
                                                                        px: 1,
                                                                        py: 0.5,
                                                                        borderRadius: 1
                                                                    }}>
                                                                        {client.highest_risk_level === 'critical' ? 'Critical' : 
                                                                         client.highest_risk_level === 'high' ? 'High' : 
                                                                         client.highest_risk_level === 'moderate' ? 'Moderate' : 'Low'}
                                                                    </Box>
                                                                </TableCell>
                                                                <TableCell>
                                                                    {client.highest_risk_type === 'self_harm' ? 'Self Harm' :
                                                                     client.highest_risk_type === 'suicide' ? 'Suicide' :
                                                                     client.highest_risk_type === 'substance' ? 'Substance Use' :
                                                                     client.highest_risk_type === 'emotional' ? 'Emotional' : 
                                                                     client.highest_risk_type === 'overall' ? 'Overall' : 'Unknown'}
                                                                </TableCell>
                                                                <TableCell>{client.last_assessment_date}</TableCell>
                                                                <TableCell>
                                                                    <Button 
                                                                        size="small" 
                                                                        variant="contained" 
                                                                        color="primary"
                                                                        href={`/clients/${client.id}/risk`}
                                                                    >
                                                                        View Details
                                                                    </Button>
                                                                </TableCell>
                                                            </TableRow>
                                                        ))}
                                                    </TableBody>
                                                </Table>
                                            </TableContainer>
                                            {dashboardData.high_risk_clients.length > 5 && (
                                                <Box sx={{ mt: 2, textAlign: 'center' }}>
                                                    <Button 
                                                        onClick={() => setCurrentTab(1)}
                                                        color="primary"
                                                    >
                                                        View All {dashboardData.high_risk_clients.length} High Risk Clients
                                                    </Button>
                                                </Box>
                                            )}
                                        </CardContent>
                                    </Card>
                                </Grid>
                            </Grid>
                        </Box>
                    )}

                    {/* High Risk Clients Tab */}
                    {currentTab === 1 && (
                        <Card>
                            <CardContent>
                                <Typography variant="h6" gutterBottom>
                                    High Risk Clients
                                </Typography>
                                <TableContainer component={Paper}>
                                    <Table>
                                        <TableHead>
                                            <TableRow>
                                                <TableCell>Client Name</TableCell>
                                                <TableCell>Highest Risk</TableCell>
                                                <TableCell>Risk Type</TableCell>
                                                <TableCell>Last Assessment</TableCell>
                                                <TableCell>Actions</TableCell>
                                            </TableRow>
                                        </TableHead>
                                        <TableBody>
                                            {dashboardData.high_risk_clients.map(client => (
                                                <TableRow key={client.id}>
                                                    <TableCell>{client.name}</TableCell>
                                                    <TableCell>
                                                        <Box sx={{
                                                            display: 'inline-block',
                                                            color: 'white',
                                                            bgcolor: getRiskLevelColor(client.highest_risk_level),
                                                            px: 1,
                                                            py: 0.5,
                                                            borderRadius: 1
                                                        }}>
                                                            {client.highest_risk_level === 'critical' ? 'Critical' : 
                                                             client.highest_risk_level === 'high' ? 'High' : 
                                                             client.highest_risk_level === 'moderate' ? 'Moderate' : 'Low'}
                                                        </Box>
                                                    </TableCell>
                                                    <TableCell>
                                                        {client.highest_risk_type === 'self_harm' ? 'Self Harm' :
                                                         client.highest_risk_type === 'suicide' ? 'Suicide' :
                                                         client.highest_risk_type === 'substance' ? 'Substance Use' :
                                                         client.highest_risk_type === 'emotional' ? 'Emotional' :
                                                         client.highest_risk_type === 'overall' ? 'Overall' : 'Unknown'}
                                                    </TableCell>
                                                    <TableCell>{client.last_assessment_date}</TableCell>
                                                    <TableCell>
                                                        <Button 
                                                            size="small" 
                                                            variant="contained" 
                                                            color="primary"
                                                            href={`/clients/${client.id}/risk`}
                                                        >
                                                            View Details
                                                        </Button>
                                                    </TableCell>
                                                </TableRow>
                                            ))}
                                        </TableBody>
                                    </Table>
                                </TableContainer>
                            </CardContent>
                        </Card>
                    )}

                    {/* Critical Assessments Tab */}
                    {currentTab === 2 && (
                        <Card>
                            <CardContent>
                                <Typography variant="h6" gutterBottom>
                                    Critical Risk Assessments
                                </Typography>
                                <TableContainer component={Paper}>
                                    <Table>
                                        <TableHead>
                                            <TableRow>
                                                <TableCell>Client</TableCell>
                                                <TableCell>Risk Type</TableCell>
                                                <TableCell>Generated At</TableCell>
                                                <TableCell>Reviewed</TableCell>
                                                <TableCell>Notes</TableCell>
                                                <TableCell>Actions</TableCell>
                                            </TableRow>
                                        </TableHead>
                                        <TableBody>
                                            {dashboardData.critical_risk_assessments.map(assessment => (
                                                <TableRow key={assessment.id}>
                                                    <TableCell>{assessment.client_name}</TableCell>
                                                    <TableCell>{assessment.risk_type_label}</TableCell>
                                                    <TableCell>{assessment.generated_at}</TableCell>
                                                    <TableCell>{assessment.is_reviewed ? 'Yes' : 'No'}</TableCell>
                                                    <TableCell>
                                                        {assessment.notes ? 
                                                            assessment.notes.length > 50 ? 
                                                                assessment.notes.substring(0, 50) + '...' : 
                                                                assessment.notes
                                                            : 'No notes'}
                                                    </TableCell>
                                                    <TableCell>
                                                        <Button 
                                                            size="small" 
                                                            variant="contained" 
                                                            color="primary"
                                                            href={`/risk-assessments/${assessment.id}`}
                                                        >
                                                            View Details
                                                        </Button>
                                                    </TableCell>
                                                </TableRow>
                                            ))}
                                        </TableBody>
                                    </Table>
                                </TableContainer>
                            </CardContent>
                        </Card>
                    )}

                    {/* Recent Alerts Tab */}
                    {currentTab === 3 && (
                        <Card>
                            <CardContent>
                                <Typography variant="h6" gutterBottom>
                                    Recent Alerts
                                </Typography>
                                <TableContainer component={Paper}>
                                    <Table>
                                        <TableHead>
                                            <TableRow>
                                                <TableCell>Client</TableCell>
                                                <TableCell>Risk Type</TableCell>
                                                <TableCell>Risk Level</TableCell>
                                                <TableCell>Trigger Source</TableCell>
                                                <TableCell>Created At</TableCell>
                                                <TableCell>Status</TableCell>
                                                <TableCell>Actions</TableCell>
                                            </TableRow>
                                        </TableHead>
                                        <TableBody>
                                            {dashboardData.recent_alerts.map(alert => (
                                                <TableRow key={alert.id}>
                                                    <TableCell>{alert.client_name}</TableCell>
                                                    <TableCell>{alert.risk_type_label}</TableCell>
                                                    <TableCell>
                                                        <Box sx={{
                                                            display: 'inline-block',
                                                            color: 'white',
                                                            bgcolor: getRiskLevelColor(alert.risk_level),
                                                            px: 1,
                                                            py: 0.5,
                                                            borderRadius: 1
                                                        }}>
                                                            {alert.risk_level_label}
                                                        </Box>
                                                    </TableCell>
                                                    <TableCell>{alert.trigger_source_label}</TableCell>
                                                    <TableCell>{alert.created_at}</TableCell>
                                                    <TableCell>
                                                        {alert.is_resolved ? 'Resolved' : 
                                                        alert.is_acknowledged ? 'Acknowledged' : 
                                                        alert.is_escalated ? 'Escalated' : 'Pending'}
                                                    </TableCell>
                                                    <TableCell>
                                                        <Button 
                                                            size="small" 
                                                            variant="contained" 
                                                            color="primary"
                                                            href={`/risk-alerts/${alert.id}`}
                                                        >
                                                            View Details
                                                        </Button>
                                                    </TableCell>
                                                </TableRow>
                                            ))}
                                        </TableBody>
                                    </Table>
                                </TableContainer>
                            </CardContent>
                        </Card>
                    )}

                    {/* Risk Distribution Tab */}
                    {currentTab === 4 && (
                        <Card>
                            <CardContent>
                                <Typography variant="h6" gutterBottom>
                                    Risk Distribution
                                </Typography>
                                <Box sx={{ height: 400 }}>
                                    <ResponsiveContainer width="100%" height="100%">
                                        <BarChart
                                            data={dashboardData.risk_distribution.map(item => ({
                                                name: item.risk_type_label,
                                                ...item.levels.reduce((acc, level) => {
                                                    acc[level.risk_level_label] = level.count;
                                                    return acc;
                                                }, {})
                                            }))}
                                        >
                                            <CartesianGrid strokeDasharray="3 3" />
                                            <XAxis dataKey="name" />
                                            <YAxis />
                                            <Tooltip />
                                            <Legend />
                                            {riskLevels.map(level => (
                                                <Bar
                                                    key={level.value}
                                                    dataKey={level.label}
                                                    fill={getRiskLevelColor(level.value)}
                                                />
                                            ))}
                                        </BarChart>
                                    </ResponsiveContainer>
                                </Box>

                                <Typography variant="h6" sx={{ mt: 4, mb: 2 }}>
                                    Distribution Details
                                </Typography>
                                <TableContainer component={Paper}>
                                    <Table>
                                        <TableHead>
                                            <TableRow>
                                                <TableCell>Risk Type</TableCell>
                                                <TableCell>Low</TableCell>
                                                <TableCell>Moderate</TableCell>
                                                <TableCell>High</TableCell>
                                                <TableCell>Critical</TableCell>
                                                <TableCell>Total</TableCell>
                                            </TableRow>
                                        </TableHead>
                                        <TableBody>
                                            {dashboardData.risk_distribution.map(item => {
                                                const counts = {};
                                                let total = 0;
                                                
                                                item.levels.forEach(level => {
                                                    counts[level.risk_level] = level.count;
                                                    total += level.count;
                                                });
                                                
                                                return (
                                                    <TableRow key={item.risk_type}>
                                                        <TableCell>{item.risk_type_label}</TableCell>
                                                        <TableCell>{counts.low || 0}</TableCell>
                                                        <TableCell>{counts.moderate || 0}</TableCell>
                                                        <TableCell>{counts.high || 0}</TableCell>
                                                        <TableCell>{counts.critical || 0}</TableCell>
                                                        <TableCell>{total}</TableCell>
                                                    </TableRow>
                                                );
                                            })}
                                        </TableBody>
                                    </Table>
                                </TableContainer>
                            </CardContent>
                        </Card>
                    )}

                    {/* Risk Trends Tab */}
                    {currentTab === 5 && (
                        <Card>
                            <CardContent>
                                <Typography variant="h6" gutterBottom>
                                    Risk Trends Over Time
                                </Typography>
                                <Box sx={{ height: 400 }}>
                                    <ResponsiveContainer width="100%" height="100%">
                                        <LineChart>
                                            <CartesianGrid strokeDasharray="3 3" />
                                            <XAxis 
                                                dataKey="date" 
                                                type="category"
                                            />
                                            <YAxis />
                                            <Tooltip />
                                            <Legend />
                                            {dashboardData.risk_trends.map((trend, index) => (
                                                <Line
                                                    key={trend.risk_type}
                                                    type="monotone"
                                                    data={trend.data_points}
                                                    dataKey="average_severity"
                                                    name={trend.risk_type_label}
                                                    stroke={index === 0 ? '#8884d8' : 
                                                            index === 1 ? '#82ca9d' : 
                                                            index === 2 ? '#ffc658' : 
                                                            index === 3 ? '#ff8042' : '#a4de6c'}
                                                />
                                            ))}
                                        </LineChart>
                                    </ResponsiveContainer>
                                </Box>
                                
                                <Typography variant="h6" sx={{ mt: 4, mb: 2 }}>
                                    Trend Details
                                </Typography>
                                <TableContainer component={Paper}>
                                    <Table>
                                        <TableHead>
                                            <TableRow>
                                                <TableCell>Risk Type</TableCell>
                                                <TableCell>Current Trend</TableCell>
                                                <TableCell>Average Severity</TableCell>
                                                <TableCell>Change</TableCell>
                                            </TableRow>
                                        </TableHead>
                                        <TableBody>
                                            {dashboardData.risk_trends.map(trend => {
                                                // Calculate current trend direction
                                                const dataPoints = trend.data_points;
                                                let direction = 'Stable';
                                                let changeClass = '';
                                                
                                                if (dataPoints.length >= 2) {
                                                    const lastPoint = dataPoints[dataPoints.length - 1];
                                                    const prevPoint = dataPoints[dataPoints.length - 2];
                                                    
                                                    if (lastPoint.average_severity > prevPoint.average_severity) {
                                                        direction = 'Increasing';
                                                        changeClass = 'text-danger';
                                                    } else if (lastPoint.average_severity < prevPoint.average_severity) {
                                                        direction = 'Decreasing';
                                                        changeClass = 'text-success';
                                                    }
                                                }
                                                
                                                // Calculate average severity
                                                const avgSeverity = dataPoints.length > 0 
                                                    ? dataPoints.reduce((sum, point) => sum + point.average_severity, 0) / dataPoints.length
                                                    : 0;
                                                
                                                return (
                                                    <TableRow key={trend.risk_type}>
                                                        <TableCell>{trend.risk_type_label}</TableCell>
                                                        <TableCell className={changeClass}>{direction}</TableCell>
                                                        <TableCell>{avgSeverity.toFixed(2)}</TableCell>
                                                        <TableCell>
                                                            {dataPoints.length >= 2 && (
                                                                <span className={changeClass}>
                                                                    {direction === 'Increasing' && '↑'}
                                                                    {direction === 'Decreasing' && '↓'}
                                                                    {direction === 'Stable' && '→'}
                                                                </span>
                                                            )}
                                                        </TableCell>
                                                    </TableRow>
                                                );
                                            })}
                                        </TableBody>
                                    </Table>
                                </TableContainer>
                            </CardContent>
                        </Card>
                    )}
                </>
            )}
        </div>
    );
};

export default RiskMonitoringDashboard;
