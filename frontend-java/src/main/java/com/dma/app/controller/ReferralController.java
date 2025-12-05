package com.dma.app.controller;

import com.dma.app.dto.UserDto;
import com.dma.app.service.ApiClient;
import com.fasterxml.jackson.databind.JsonNode;
import com.fasterxml.jackson.databind.ObjectMapper;
import jakarta.servlet.http.HttpSession;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;

@Controller
public class ReferralController {

    private final ApiClient apiClient;
    private final ObjectMapper objectMapper = new ObjectMapper();

    public ReferralController(ApiClient apiClient) {
        this.apiClient = apiClient;
    }

    @GetMapping("/user/referrals")
    public String referrals(HttpSession session, Model model) {
        String token = (String) session.getAttribute("jwt");
        if (token == null || token.isEmpty()) return "redirect:/auth/login";

        UserDto user = (UserDto) session.getAttribute("userDto");
        if (user == null) {
            // fallback: fetch from dashboard endpoint
            return "redirect:/user/dashboard";
        }

        try {
            String json = apiClient.get("/referrals/history", token).block();
            JsonNode root = objectMapper.readTree(json);
            model.addAttribute("referrals", root.path("referrals"));
            model.addAttribute("referralCode", user.getReferral_code());
            model.addAttribute("referralLink", "http://localhost:8080/auth/register?ref=" + user.getReferral_code());
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load referrals: " + e.getMessage());
        }

        return "user/referrals";
    }
}


