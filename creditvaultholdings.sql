-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 05, 2025 at 03:05 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `creditvaultholdings`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(500) NOT NULL,
  `password` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `phone` varchar(500) NOT NULL,
  `BTC_wallet` varchar(500) NOT NULL,
  `ETH_wallet` varchar(500) NOT NULL,
  `USDT_wallet` varchar(500) NOT NULL,
  `LTC_wallet` varchar(500) NOT NULL,
  `DOGE_wallet` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `email`, `phone`, `BTC_wallet`, `ETH_wallet`, `USDT_wallet`, `LTC_wallet`, `DOGE_wallet`) VALUES
(1, 'Admin', '1234', 'support@creditvaultholdings.com', '+60109309179', 'fjwlkwebwebwqke', 'hdnsldsdbsndsdsd1', 'sasagshnf,,fffff2', 'JLFHKJDKFF', 'WEREKLREWRER');

-- --------------------------------------------------------

--
-- Table structure for table `card_requests`
--

CREATE TABLE `card_requests` (
  `id` int(11) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `card_type` varchar(500) NOT NULL,
  `note` varchar(500) NOT NULL,
  `time` varchar(500) NOT NULL,
  `date` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `credit_debit_transactions`
--

CREATE TABLE `credit_debit_transactions` (
  `id` int(11) NOT NULL,
  `transaction_id` varchar(500) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `transaction_type` varchar(500) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `description` varchar(500) NOT NULL,
  `time` varchar(500) NOT NULL,
  `date` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `credit_debit_transactions`
--

INSERT INTO `credit_debit_transactions` (`id`, `transaction_id`, `user_id`, `transaction_type`, `amount`, `description`, `time`, `date`, `time_created`, `status`) VALUES
(7, '65dc85f7d83cb', '65dc74a289789', 'Credit', '3000', 'Bonus', '1708951031', '2019-06-02', 'Feb,26,2024 01:37 PM', 'Completed'),
(8, '65dc86a60fdb8', '65dc74a289789', 'Credit', '1000', 'fee', '1708951206', '2020-03-11', 'Feb,26,2024 01:40 PM', 'Completed'),
(9, '65dc86d9b4f35', '65dc74a289789', 'Credit', '6000', 'Gag', '1708951257', '2018-01-12', 'Feb,26,2024 01:40 PM', 'Completed'),
(10, '65eb717427356', '65dc74a289789', 'Debit', '1500', 'Domestic Transfer', '1709928820', '2024-03-08', 'Mar,08,2024 09:13 PM', 'Completed'),
(11, '65eb734d75c82', '65dc74a289789', 'Debit', '3000', 'Wire Transfer', '1709929293', '2024-03-08', 'Mar,08,2024 09:21 PM', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `deposits`
--

CREATE TABLE `deposits` (
  `id` int(11) NOT NULL,
  `deposit_id` varchar(500) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `deposit_type` varchar(500) NOT NULL,
  `coin_type` varchar(500) NOT NULL,
  `wallet_address` varchar(500) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `image` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL,
  `time` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `domestic_transfers`
--

CREATE TABLE `domestic_transfers` (
  `id` int(11) NOT NULL,
  `transfer_id` varchar(500) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `account_name` varchar(500) NOT NULL,
  `bank_name` varchar(500) NOT NULL,
  `account_number` varchar(500) NOT NULL,
  `account_type` varchar(500) NOT NULL,
  `narration` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL,
  `time` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `domestic_transfers`
--

INSERT INTO `domestic_transfers` (`id`, `transfer_id`, `user_id`, `amount`, `account_name`, `bank_name`, `account_number`, `account_type`, `narration`, `status`, `time`, `time_created`) VALUES
(8, '65eb7174027bb', '65dc74a289789', '1500', 'James Cowell', 'Wells Fargo', '9941793401', 'Checking', 'Payment Fee', 'In Progress', '1709928820', 'Mar,08,2024 09:13 PM');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `loan_id` varchar(500) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `purpose` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL,
  `time` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `title` varchar(500) NOT NULL,
  `message` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` int(11) NOT NULL,
  `otp_code` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL,
  `time` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_keys`
--

CREATE TABLE `password_reset_keys` (
  `id` int(11) NOT NULL,
  `key_id` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `referrals`
--

CREATE TABLE `referrals` (
  `id` int(11) NOT NULL,
  `referrer_id` varchar(500) NOT NULL,
  `referred_id` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `account_number` varchar(20) NOT NULL,
  `username` varchar(500) NOT NULL,
  `firstname` varchar(500) NOT NULL,
  `lastname` varchar(500) NOT NULL,
  `phone` varchar(500) NOT NULL,
  `email` varchar(500) NOT NULL,
  `country` varchar(500) NOT NULL,
  `password` varchar(500) NOT NULL,
  `image` varchar(500) NOT NULL,
  `balance` varchar(20) NOT NULL,
  `loan_balance` varchar(20) NOT NULL,
  `pending_balance` varchar(11) NOT NULL,
  `account_limit` varchar(500) NOT NULL,
  `currency` varchar(10) NOT NULL,
  `account_type` varchar(500) NOT NULL,
  `occupation` varchar(500) NOT NULL,
  `street_address` varchar(500) NOT NULL,
  `apartment` varchar(500) NOT NULL,
  `city` varchar(500) NOT NULL,
  `state` varchar(500) NOT NULL,
  `zip_code` varchar(500) NOT NULL,
  `ssn` varchar(500) NOT NULL,
  `date_of_birth` varchar(500) NOT NULL,
  `id_front` varchar(500) NOT NULL,
  `id_back` varchar(500) NOT NULL,
  `pin` varchar(500) NOT NULL,
  `freeze_domestic_transfers` varchar(500) NOT NULL DEFAULT 'No',
  `freeze_wire_transfers` varchar(500) NOT NULL DEFAULT 'Yes',
  `status` varchar(500) NOT NULL,
  `referral_code` varchar(500) NOT NULL,
  `time` varchar(500) NOT NULL,
  `date` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL,
  `verification_status` varchar(500) NOT NULL,
  `last_login` varchar(500) NOT NULL,
  `last_login_ip` varchar(50) NOT NULL,
  `last_login_device` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `account_number`, `username`, `firstname`, `lastname`, `phone`, `email`, `country`, `password`, `image`, `balance`, `loan_balance`, `pending_balance`, `account_limit`, `currency`, `account_type`, `occupation`, `street_address`, `apartment`, `city`, `state`, `zip_code`, `ssn`, `date_of_birth`, `id_front`, `id_back`, `pin`, `freeze_domestic_transfers`, `freeze_wire_transfers`, `status`, `referral_code`, `time`, `date`, `time_created`, `verification_status`, `last_login`, `last_login_ip`, `last_login_device`) VALUES
(28, '65dc74a289789', '9925492678', 'emmy123', 'Emmy', 'Lanes', '12612561233', 'emmy@gmail.com', 'Argentina', '1234', '65dc74a2847c4team-3.jpg', '53500', '0', '0', '500000', 'EURO', 'Fixed', 'Student', 'Oak View', 'Wall Str.', 'Maryland City', 'Maryland', '90087', '5555', '2024-02-07', '65dc74a285c4bteam-4.jpg', '65dc74a288b71team-3.jpg', '6423', 'No', 'No', 'Active', 'C97RW6', '1708946594', '26-02-24', 'Feb,26,2024 12:23 PM', 'Not Verified', 'Jan,31,2025 07:34 PM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Table structure for table `wire_transfers`
--

CREATE TABLE `wire_transfers` (
  `id` int(11) NOT NULL,
  `transfer_id` varchar(500) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `account_name` varchar(500) NOT NULL,
  `bank_name` varchar(500) NOT NULL,
  `account_number` varchar(500) NOT NULL,
  `account_type` varchar(500) NOT NULL,
  `narration` varchar(500) NOT NULL,
  `country` varchar(500) NOT NULL,
  `swift_code` varchar(500) NOT NULL,
  `routing_number` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL,
  `time` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wire_transfers`
--

INSERT INTO `wire_transfers` (`id`, `transfer_id`, `user_id`, `amount`, `account_name`, `bank_name`, `account_number`, `account_type`, `narration`, `country`, `swift_code`, `routing_number`, `status`, `time`, `time_created`) VALUES
(4, '65eb734d4d1f5', '65dc74a289789', '3000', 'Kim Joe', 'Citi Bank', '12617261721', 'Checking', 'Scholarship', 'Belarus', 'SAHAKSH6', '46374', 'In Progress', '1709929293', 'Mar,08,2024 09:21 PM');

-- --------------------------------------------------------

--
-- Table structure for table `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` int(11) NOT NULL,
  `withdrawal_id` varchar(500) NOT NULL,
  `user_id` varchar(500) NOT NULL,
  `amount` varchar(500) NOT NULL,
  `payment_method` varchar(500) NOT NULL,
  `payment_details` varchar(500) NOT NULL,
  `status` varchar(500) NOT NULL,
  `time` varchar(500) NOT NULL,
  `date` varchar(500) NOT NULL,
  `time_created` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `card_requests`
--
ALTER TABLE `card_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `credit_debit_transactions`
--
ALTER TABLE `credit_debit_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deposits`
--
ALTER TABLE `deposits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `domestic_transfers`
--
ALTER TABLE `domestic_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_keys`
--
ALTER TABLE `password_reset_keys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `referrals`
--
ALTER TABLE `referrals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wire_transfers`
--
ALTER TABLE `wire_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `card_requests`
--
ALTER TABLE `card_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `credit_debit_transactions`
--
ALTER TABLE `credit_debit_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `deposits`
--
ALTER TABLE `deposits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `domestic_transfers`
--
ALTER TABLE `domestic_transfers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_reset_keys`
--
ALTER TABLE `password_reset_keys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `referrals`
--
ALTER TABLE `referrals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `wire_transfers`
--
ALTER TABLE `wire_transfers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
