package com.dma.app.controller;

import com.dma.app.service.ApiClient;
import com.fasterxml.jackson.databind.JsonNode;
import com.fasterxml.jackson.databind.ObjectMapper;
import jakarta.servlet.http.HttpSession;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestParam;

@Controller
public class WalletController {

    private final ApiClient apiClient;
    private final ObjectMapper objectMapper = new ObjectMapper();

    public WalletController(ApiClient apiClient) {
        this.apiClient = apiClient;
    }

    @GetMapping("/user/wallet")
    public String wallet(HttpSession session, Model model) {
        String token = (String) session.getAttribute("jwt");
        if (token == null || token.isEmpty()) return "redirect:/auth/login";

        try {
            String json = apiClient.get("/wallet/transactions", token).block();
            JsonNode root = objectMapper.readTree(json);
            model.addAttribute("deposits", root.path("deposits"));
            model.addAttribute("withdrawals", root.path("withdrawals"));
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load wallet: " + e.getMessage());
        }
        return "user/wallet";
    }

    @PostMapping("/user/wallet/deposit")
    public String deposit(@RequestParam double amount, HttpSession session, Model model) {
        String token = (String) session.getAttribute("jwt");
        if (token == null || token.isEmpty()) return "redirect:/auth/login";

        try {
            var body = new java.util.HashMap<String, Object>();
            body.put("amount", amount);
            apiClient.post("/wallet/deposit", body, token).block();
        } catch (Exception e) {
            model.addAttribute("error", "Deposit failed: " + e.getMessage());
        }
        return "redirect:/user/wallet";
    }

    @PostMapping("/user/wallet/withdraw")
    public String withdraw(@RequestParam double amount, HttpSession session, Model model) {
        String token = (String) session.getAttribute("jwt");
        if (token == null || token.isEmpty()) return "redirect:/auth/login";

        try {
            var body = new java.util.HashMap<String, Object>();
            body.put("amount", amount);
            apiClient.post("/wallet/withdraw", body, token).block();
        } catch (Exception e) {
            model.addAttribute("error", "Withdrawal failed: " + e.getMessage());
        }
        return "redirect:/user/wallet";
    }
}


