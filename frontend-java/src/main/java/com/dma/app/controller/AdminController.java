package com.dma.app.controller;

import com.dma.app.service.ApiClient;
import com.fasterxml.jackson.databind.JsonNode;
import com.fasterxml.jackson.databind.ObjectMapper;
import jakarta.servlet.http.HttpSession;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.*;

@Controller
@RequestMapping("/admin")
public class AdminController {

    private final ApiClient apiClient;
    private final ObjectMapper objectMapper = new ObjectMapper();

    public AdminController(ApiClient apiClient) {
        this.apiClient = apiClient;
    }

    private boolean ensureAdmin(HttpSession session) {
        String role = (String) session.getAttribute("userRole");
        return role != null && role.equalsIgnoreCase("admin");
    }

    @GetMapping("/dashboard")
    public String dashboard(HttpSession session, Model model) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        return "admin/dashboard";
    }

    @GetMapping("/users")
    public String users(HttpSession session, Model model) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        try {
            String json = apiClient.get("/admin/users", token).block();
            JsonNode root = objectMapper.readTree(json);
            model.addAttribute("users", root.path("users"));
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load users: " + e.getMessage());
        }
        return "admin/users";
    }

    @PostMapping("/users/{id}/balance")
    public String updateBalance(@PathVariable Long id, @RequestParam double balance, HttpSession session) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        var body = new java.util.HashMap<String, Object>();
        body.put("balance", balance);
        apiClient.post("/admin/users/" + id + "/balance", body, token).block();
        return "redirect:/admin/users";
    }

    @PostMapping("/users/{id}/status")
    public String updateStatus(@PathVariable Long id, @RequestParam String status, HttpSession session) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        var body = new java.util.HashMap<String, Object>();
        body.put("status", status);
        apiClient.post("/admin/users/" + id + "/status", body, token).block();
        return "redirect:/admin/users";
    }

    @GetMapping("/deposits")
    public String deposits(HttpSession session, Model model) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        try {
            String json = apiClient.get("/admin/deposits", token).block();
            JsonNode root = objectMapper.readTree(json);
            model.addAttribute("deposits", root.path("deposits"));
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load deposits: " + e.getMessage());
        }
        return "admin/deposits";
    }

    @GetMapping("/withdrawals")
    public String withdrawals(HttpSession session, Model model) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        try {
            String json = apiClient.get("/admin/withdrawals", token).block();
            JsonNode root = objectMapper.readTree(json);
            model.addAttribute("withdrawals", root.path("withdrawals"));
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load withdrawals: " + e.getMessage());
        }
        return "admin/withdrawals";
    }

    @PostMapping("/withdrawals/{id}/approve")
    public String approveWithdrawal(@PathVariable Long id, HttpSession session) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        apiClient.post("/admin/withdrawals/" + id + "/approve", new Object(), token).block();
        return "redirect:/admin/withdrawals";
    }

    @PostMapping("/withdrawals/{id}/decline")
    public String declineWithdrawal(@PathVariable Long id,
                                    @RequestParam(required = false) String admin_note,
                                    HttpSession session) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        var body = new java.util.HashMap<String, Object>();
        body.put("admin_note", admin_note);
        apiClient.post("/admin/withdrawals/" + id + "/decline", body, token).block();
        return "redirect:/admin/withdrawals";
    }

    @GetMapping("/kyc")
    public String kycList(HttpSession session, Model model) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        try {
            String json = apiClient.get("/admin/kyc", token).block();
            JsonNode root = objectMapper.readTree(json);
            model.addAttribute("kyc", root.path("kyc"));
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load KYC: " + e.getMessage());
        }
        return "admin/kyc";
    }

    @PostMapping("/kyc/{id}/status")
    public String updateKycStatus(@PathVariable Long id,
                                  @RequestParam String status,
                                  @RequestParam(required = false) String admin_note,
                                  HttpSession session) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        var body = new java.util.HashMap<String, Object>();
        body.put("status", status);
        body.put("admin_note", admin_note);
        apiClient.post("/admin/kyc/" + id, body, token).block();
        return "redirect:/admin/kyc";
    }

    @GetMapping("/fees")
    public String fees(HttpSession session, Model model) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        try {
            String json = apiClient.get("/admin/fees", token).block();
            JsonNode root = objectMapper.readTree(json);
            model.addAttribute("fees", root.path("fees"));
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load fees: " + e.getMessage());
        }
        return "admin/fees";
    }

    @PostMapping("/fees")
    public String updateFees(@RequestParam double deposit_fee_percent,
                             @RequestParam double withdrawal_fee_percent,
                             @RequestParam double withdrawal_fee_fixed,
                             HttpSession session) {
        if (!ensureAdmin(session)) return "redirect:/auth/login";
        String token = (String) session.getAttribute("jwt");
        var body = new java.util.HashMap<String, Object>();
        body.put("deposit_fee_percent", deposit_fee_percent);
        body.put("withdrawal_fee_percent", withdrawal_fee_percent);
        body.put("withdrawal_fee_fixed", withdrawal_fee_fixed);
        apiClient.post("/admin/fees", body, token).block();
        return "redirect:/admin/fees";
    }
}


