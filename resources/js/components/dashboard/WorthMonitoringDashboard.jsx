import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { 
    Card, 
    Row, 
    Col, 
    Form, 
    Button, 
    DatePicker, 
    Select, 
    Table, 
    Statistic, 
    Spin, 
    Alert, 
    Tabs 
} from 'antd';
import { 
    PieChart, 
    Pie, 
    BarChart, 
    Bar, 
    LineChart, 
    Line, 
    XAxis, 
    YAxis, 
    CartesianGrid, 
    Tooltip, 
    Legend, 
    ResponsiveContainer 
} from 'recharts';

const { RangePicker } = DatePicker;
const { Option } = Select;
const { TabPane } = Tabs;

const WorthMonitoringDashboard = () => {
    // State
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [dashboardData, setDashboardData] = useState(null);
    const [filterOptions, setFilterOptions] = useState({
        metricTypes: [],
        riskLevels: []
    });
    const [filters, setFilters] = useState({
        start_date: null,
        end_date: null,
        risk_level: null,
        metric_types: [],
        therapist_id: null,
        organization_id: null
    });

    // Fetch filter options on mount
    useEffect(() => {
        const fetchFilterOptions = async () => {
            try {
                const response = await axios.get('/api/v1/progress-dashboard/filter-options');
                setFilterOptions(response.data.data);
            } catch (err) {
                setError('Failed to load filter options. Please try again later.');
                console.error('Error fetching filter options:', err);
            }
        };
        
        fetchFilterOptions();
    }, []);

    // Fetch dashboard data when filters change
    useEffect(() => {
        const fetchDashboardData = async () => {
            setLoading(true);
            try {
                const response = await axios.get('/api/v1/progress-dashboard', { params: filters });
                setDashboardData(response.data.data);
                setError(null);
            } catch (err) {
                setError('Failed to load dashboard data. Please try again later.');
                console.error('Error fetching dashboard data:', err);
            } finally {
                setLoading(false);
            }
        };
        
        fetchDashboardData();
    }, [filters]);

    // Handle filter changes
    const handleDateRangeChange = (dates) => {
        if (dates && dates.length === 2) {
            setFilters({
                ...filters,
                start_date: dates[0].format('YYYY-MM-DD'),
                end_date: dates[1].format('YYYY-MM-DD')
            });
        } else {
            setFilters({
                ...filters,
                start_date: null,
                end_date: null
            });
        }
    };

    const handleRiskLevelChange = (value) => {
        setFilters({
            ...filters,
            risk_level: value
        });
    };

    const handleMetricTypesChange = (values) => {
        setFilters({
            ...filters,
            metric_types: values
        });
    };

    // Client list table columns
    const clientColumns = [
        {
            title: 'Client Name',
            dataIndex: 'name',
            key: 'name',
            sorter: (a, b) => a.name.localeCompare(b.name)
        },
        {
            title: 'Risk Level',
            dataIndex: 'risk_level',
            key: 'risk_level',
            render: (riskLevel) => {
                const riskLabelMap = {
                    1: 'Very Low',
                    2: 'Low',
                    3: 'Moderate',
                    4: 'High', 
                    5: 'Very High'
                };
                const riskColorMap = {
                    1: 'green',
                    2: 'lime',
                    3: 'gold',
                    4: 'orange',
                    5: 'red'
                };
                
                return (
                    <span style={{ color: riskColorMap[riskLevel] }}>
                        {riskLabelMap[riskLevel]}
                    </span>
                );
            },
            sorter: (a, b) => a.risk_level - b.risk_level
        },
        {
            title: 'Remaining Treatment (days)',
            dataIndex: 'estimated_remaining_days',
            key: 'estimated_remaining_days',
            sorter: (a, b) => a.estimated_remaining_days - b.estimated_remaining_days
        },
        {
            title: 'Progress',
            dataIndex: 'progress',
            key: 'progress',
            render: (progress) => `${Math.round(progress * 100)}%`,
            sorter: (a, b) => a.progress - b.progress
        },
        {
            title: 'Last Analysis Date',
            dataIndex: 'latest_analysis_date',
            key: 'latest_analysis_date',
            sorter: (a, b) => new Date(a.latest_analysis_date) - new Date(b.latest_analysis_date)
        }
    ];

    // Loading state
    if (loading && !dashboardData) {
        return (
            <div style={{ textAlign: 'center', padding: '50px' }}>
                <Spin size="large" />
                <p>Loading dashboard data...</p>
            </div>
        );
    }

    // Error state
    if (error) {
        return (
            <Alert
                message="Error"
                description={error}
                type="error"
                showIcon
            />
        );
    }

    // Format data for charts
    const formatRiskLevelData = () => {
        if (!dashboardData) return [];
        
        const riskLevelLabels = {
            1: 'Very Low',
            2: 'Low',
            3: 'Moderate',
            4: 'High', 
            5: 'Very High'
        };
        
        return Object.entries(dashboardData.riskLevelDistribution).map(([level, count]) => ({
            name: riskLevelLabels[level],
            value: count
        }));
    };

    const formatMetricAveragesData = () => {
        if (!dashboardData) return [];
        
        return Object.entries(dashboardData.metricTypeAverages).map(([type, data]) => ({
            name: data.description,
            value: data.average.toFixed(2)
        }));
    };

    const formatMilestoneData = () => {
        if (!dashboardData) return [];
        
        return Object.entries(dashboardData.milestoneAchievements).map(([type, count]) => ({
            name: type.replace(/_/g, ' '),
            count
        }));
    };

    return (
        <div className="worth-monitoring-dashboard">
            <h1>WORTH Monitoring Dashboard</h1>
            
            {/* Filters */}
            <Card title="Filters" style={{ marginBottom: 20 }}>
                <Form layout="horizontal">
                    <Row gutter={16}>
                        <Col span={8}>
                            <Form.Item label="Date Range">
                                <RangePicker 
                                    onChange={handleDateRangeChange}
                                    allowClear
                                />
                            </Form.Item>
                        </Col>
                        <Col span={8}>
                            <Form.Item label="Risk Level">
                                <Select
                                    placeholder="Select Risk Level"
                                    allowClear
                                    onChange={handleRiskLevelChange}
                                    style={{ width: '100%' }}
                                >
                                    {filterOptions.riskLevels?.map(level => (
                                        <Option key={level.value} value={level.value}>
                                            {level.label}
                                        </Option>
                                    ))}
                                </Select>
                            </Form.Item>
                        </Col>
                        <Col span={8}>
                            <Form.Item label="Metric Types">
                                <Select
                                    mode="multiple"
                                    placeholder="Select Metric Types"
                                    allowClear
                                    onChange={handleMetricTypesChange}
                                    style={{ width: '100%' }}
                                >
                                    {filterOptions.metricTypes?.map(type => (
                                        <Option key={type.value} value={type.value}>
                                            {type.label}
                                        </Option>
                                    ))}
                                </Select>
                            </Form.Item>
                        </Col>
                    </Row>
                </Form>
            </Card>
            
            {dashboardData && (
                <>
                    {/* Summary Statistics */}
                    <Row gutter={16} style={{ marginBottom: 20 }}>
                        <Col span={8}>
                            <Card>
                                <Statistic
                                    title="Total Clients"
                                    value={dashboardData.totalClients}
                                />
                            </Card>
                        </Col>
                        <Col span={8}>
                            <Card>
                                <Statistic
                                    title="Average Treatment Duration (days)"
                                    value={dashboardData.averageTreatmentDays}
                                />
                            </Card>
                        </Col>
                        <Col span={8}>
                            <Card>
                                <Statistic
                                    title="High Risk Clients"
                                    value={
                                        (dashboardData.riskLevelDistribution[4] || 0) +
                                        (dashboardData.riskLevelDistribution[5] || 0)
                                    }
                                    valueStyle={{ color: '#cf1322' }}
                                />
                            </Card>
                        </Col>
                    </Row>
                    
                    {/* Charts */}
                    <Tabs defaultActiveKey="1">
                        <TabPane tab="Risk Distribution" key="1">
                            <Card title="Client Risk Level Distribution">
                                <ResponsiveContainer width="100%" height={400}>
                                    <PieChart>
                                        <Pie
                                            data={formatRiskLevelData()}
                                            dataKey="value"
                                            nameKey="name"
                                            cx="50%"
                                            cy="50%"
                                            outerRadius={150}
                                            fill="#8884d8"
                                            label
                                        >
                                            {formatRiskLevelData().map((entry, index) => (
                                                <Cell key={`cell-${index}`} fill={
                                                    ['#52c41a', '#87d068', '#faad14', '#fa8c16', '#f5222d'][index]
                                                } />
                                            ))}
                                        </Pie>
                                        <Tooltip />
                                        <Legend />
                                    </PieChart>
                                </ResponsiveContainer>
                            </Card>
                        </TabPane>
                        
                        <TabPane tab="Metrics Overview" key="2">
                            <Card title="Average Metric Values">
                                <ResponsiveContainer width="100%" height={400}>
                                    <BarChart data={formatMetricAveragesData()}>
                                        <CartesianGrid strokeDasharray="3 3" />
                                        <XAxis dataKey="name" />
                                        <YAxis />
                                        <Tooltip />
                                        <Legend />
                                        <Bar dataKey="value" fill="#8884d8" />
                                    </BarChart>
                                </ResponsiveContainer>
                            </Card>
                        </TabPane>
                        
                        <TabPane tab="Milestones" key="3">
                            <Card title="Milestone Achievements">
                                <ResponsiveContainer width="100%" height={400}>
                                    <BarChart data={formatMilestoneData()}>
                                        <CartesianGrid strokeDasharray="3 3" />
                                        <XAxis dataKey="name" />
                                        <YAxis />
                                        <Tooltip />
                                        <Legend />
                                        <Bar dataKey="count" fill="#82ca9d" />
                                    </BarChart>
                                </ResponsiveContainer>
                            </Card>
                        </TabPane>
                    </Tabs>
                    
                    {/* Client Table */}
                    <Card title="Client Progress" style={{ marginTop: 20 }}>
                        <Table
                            columns={clientColumns}
                            dataSource={dashboardData.clientsData}
                            rowKey="id"
                            pagination={{ pageSize: 10 }}
                        />
                    </Card>
                </>
            )}
        </div>
    );
};

export default WorthMonitoringDashboard;
