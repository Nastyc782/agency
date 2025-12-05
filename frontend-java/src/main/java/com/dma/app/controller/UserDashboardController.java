package com.dma.app.controller;

import com.dma.app.dto.DashboardDto;
import com.dma.app.service.ApiClient;
import com.fasterxml.jackson.databind.ObjectMapper;
import jakarta.servlet.http.HttpSession;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;

@Controller
public class UserDashboardController {

    private final ApiClient apiClient;
    private final ObjectMapper objectMapper = new ObjectMapper();

    public UserDashboardController(ApiClient apiClient) {
        this.apiClient = apiClient;
    }

    @GetMapping("/user/dashboard")
    public String dashboard(HttpSession session, Model model) {
        String token = (String) session.getAttribute("jwt");
        if (token == null || token.isEmpty()) {
            return "redirect:/auth/login";
        }

        try {
            String json = apiClient.get("/user/dashboard", token).block();
            DashboardDto dashboard = objectMapper.readValue(json, DashboardDto.class);

            session.setAttribute("userDto", dashboard.getUser());
            model.addAttribute("user", dashboard.getUser());
            model.addAttribute("packages", dashboard.getPackages());
            model.addAttribute("activities", dashboard.getActivities());

            return "user/dashboard";
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load dashboard: " + e.getMessage());
            return "user/dashboard";
        }
    }
}



