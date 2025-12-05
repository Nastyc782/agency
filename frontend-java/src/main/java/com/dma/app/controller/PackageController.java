package com.dma.app.controller;

import com.dma.app.service.ApiClient;
import com.fasterxml.jackson.databind.JsonNode;
import com.fasterxml.jackson.databind.ObjectMapper;
import jakarta.servlet.http.HttpSession;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;

@Controller
public class PackageController {

    private final ApiClient apiClient;
    private final ObjectMapper objectMapper = new ObjectMapper();

    public PackageController(ApiClient apiClient) {
        this.apiClient = apiClient;
    }

    @GetMapping("/user/packages")
    public String listPackages(HttpSession session, Model model) {
        String token = (String) session.getAttribute("jwt");
        if (token == null || token.isEmpty()) return "redirect:/auth/login";

        try {
            String json = apiClient.get("/packages", token).block();
            JsonNode root = objectMapper.readTree(json);
            model.addAttribute("packages", root.path("packages"));
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load packages: " + e.getMessage());
        }
        return "user/packages";
    }

    @PostMapping("/user/packages/{id}/purchase")
    public String purchasePackage(@PathVariable("id") Long id, HttpSession session, Model model) {
        String token = (String) session.getAttribute("jwt");
        if (token == null || token.isEmpty()) return "redirect:/auth/login";

        try {
            apiClient.post("/packages/" + id + "/purchase", new Object(), token).block();
            return "redirect:/user/dashboard";
        } catch (Exception e) {
            model.addAttribute("error", "Failed to purchase package: " + e.getMessage());
            return "redirect:/user/packages";
        }
    }
}


