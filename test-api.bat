@echo off
echo Testing API with valid API Key...
curl -X GET "http://127.0.0.1:8000/api/company-profile" -H "X-API-KEY: MY-SECRET-KEY-123" -H "Content-Type: application/json"
echo.
echo.
echo Testing API without API Key (should fail)...
curl -X GET "http://127.0.0.1:8000/api/company-profile" -H "Content-Type: application/json"
echo.
echo.
echo Testing API with wrong API Key (should fail)...
curl -X GET "http://127.0.0.1:8000/api/company-profile" -H "X-API-KEY: WRONG-KEY" -H "Content-Type: application/json"
