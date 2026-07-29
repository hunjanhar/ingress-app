# Ingress App Project

A multi-application project featuring automated CI/CD pipelines using GitHub Actions, Kubernetes deployment, infrastructure management with Terraform, and server configuration via Ansible.

## Architecture Overview
![Project Architecture](assets/architecture.png)

## News App
![News App Layout](assets/news-app.png)

## Dictionary App
![Dictionary App Layout](assets/dict-app.png)

## Project Structure
- `dict-app/`: The Dictionary application (PHP-based).
- `news-app/`: The News application (Frontend).
- `terraform/`: Terraform files for provisioning EC2 and VPC resources.
- `terraform/playbooks/`: Ansible playbooks and roles for automating server configuration and software installation.
- `.github/workflows/`: Centralized orchestration for CI/CD.

## CI/CD Pipeline
The project uses a unified **Multi-App Pipeline** triggered on push to the `main` branch. The process includes:
1. **Infrastructure Provisioning**: Terraform deploys the VPC and EC2 instance.
2. **Configuration Management**: Ansible configures the EC2 instance (installing Docker, Minikube, Helm, etc.).
3. **Test**: PHP Linting and static code analysis.
4. **Security Scan**: Trivy and Semgrep vulnerability scans.
5. **Build**: Docker image creation and pushing to DockerHub.
6. **Deploy**: Automatic deployment to EC2 using Kubernetes manifests.
7. **Notify**: Email notification with deployment status.

## Tech Stack & Tools
The pipeline leverages the following tools to ensure code quality, security, and smooth deployment:

| Category | Tools Used |
| :--- | :--- |
| **Testing & Linting** | PHP (Linting), PHPUnit, Node.js |
| **Security (SAST/DAST)** | **Trivy**, **TruffleHog**, **Semgrep** |
| **Configuration Management** | **Ansible** |
| **Build & Containerization** | Docker, Docker Buildx |
| **Orchestration & Infra** | Kubernetes (`kubectl`), Helm, Minikube (EC2 Runtime) |
| **Infrastructure as Code** | Terraform |

## Configuration Management (Ansible)
We use Ansible to automate the environment setup on the provisioned EC2 instance. The playbooks located in `terraform/playbooks/` are responsible for:
- Updating system packages and dependencies.
- Installing and configuring **Docker**.
- Installing **Minikube** and initializing the Kubernetes cluster.
- Setting up **Helm** repositories.
- Deploying the **Prometheus/Grafana** monitoring stack and **Nginx Ingress Controller**.

## Networking & Ingress
This project uses **Kubernetes Ingress** to route external traffic to the services.
- The applications are configured via `k8s/prod/ingress.yml` files.
- Accessing the apps: Once deployed, the apps are accessible via the configured hostnames on your server's IP.

## Configuration & Prerequisites

### 1. Repository Secrets
Navigate to **Settings > Secrets and variables > Actions > New repository secret** and add the following:

| Secret Name | Value Example |
| :--- | :--- |
| `DOCKERHUB_USERNAME` | `your_dockerhub_username` |
| `DOCKERHUB_TOKEN` | `dckr_pat_your_secret_token_here` |
| `private_key` | `-----BEGIN RSA PRIVATE KEY-----...` |
| `MAIL_USERNAME` | `ci-alerts@gmail.com` |
| `MAIL_APP_PASSWORD` | `abcd-efgh-ijkl-mnop` |
| `EMAIL` | `your-personal-email@domain.com` |

### 2. Repository Variables
Navigate to **Settings > Secrets and variables > Actions > Repository variables > New repository variable** and add the following:

| Variable Name | Value Example |
| :--- | :--- |
| `SERVER_IP` | `54.210.23.45` |

## Deployment
1. Configure the Secrets and Variables listed above in your GitHub repository.
2. Push your code to the `main` branch:
   ```bash
   git push origin main

## License
Distributed under the MIT License. See LICENSE for more information.