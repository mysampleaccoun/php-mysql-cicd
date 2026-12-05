
pipeline {
    agent any

    environment {
        AWS_REGION = 'ap-southeast-2'
        AWS_ACCOUNT_ID = '265233845234'
        ECR_REPOSITORY = 'php-mysql-app'
        IMAGE_TAG = "${BUILD_NUMBER}"
        ECR_REGISTRY = "${AWS_ACCOUNT_ID}.dkr.ecr.${AWS_REGION}.amazonaws.com"

        K8S_NAMESPACE = 'php-mysql'
        KUBECONFIG = '/var/lib/jenkins/.kube/config'
    }

    stages {

        stage('Checkout') {
            steps {
                echo 'Checking out PHP application from GitHub'
                checkout scm
            }
        }

        stage('Build Docker Image') {
            steps {
                echo 'Building PHP Docker image'
                sh 'docker build -t php-mysql-app:${BUILD_NUMBER} .'
            }
        }

        stage('Login to ECR') {
            steps {
                echo 'Authenticating with Amazon ECR'
                sh '''
                    aws ecr get-login-password --region ${AWS_REGION} |
                    docker login --username AWS --password-stdin ${ECR_REGISTRY}
                '''
            }
        }

        stage('Push to ECR') {
            steps {
                echo 'Tagging and pushing image to ECR'
                sh '''
                    docker tag php-mysql-app:${BUILD_NUMBER} \
                    ${ECR_REGISTRY}/${ECR_REPOSITORY}:${IMAGE_TAG}

                    docker push \
                    ${ECR_REGISTRY}/${ECR_REPOSITORY}:${IMAGE_TAG}
                '''
            }
        }

        stage('Deploy to Kubernetes') {
            steps {
                echo 'Refreshing ECR pull secret and deploying with Helm'

                sh '''#!/bin/bash
                    set -euo pipefail

                    ECR_TOKEN=$(aws ecr get-login-password \
                        --region "$AWS_REGION")

                    kubectl create secret docker-registry ecr-registry-secret \
                        --namespace "$K8S_NAMESPACE" \
                        --docker-server="$ECR_REGISTRY" \
                        --docker-username=AWS \
                        --docker-password="$ECR_TOKEN" \
                        --dry-run=client -o yaml | kubectl apply -f -

                    unset ECR_TOKEN

                    helm upgrade --install php-mysql-release \
                        helm/php-mysql-chart \
                        --namespace "$K8S_NAMESPACE" \
                        --set-string php.image.tag="$IMAGE_TAG" \
                        --wait \
                        --timeout 5m

                    kubectl rollout status deployment/php-app \
                        --namespace "$K8S_NAMESPACE" \
                        --timeout=180s

                    kubectl get pods --namespace "$K8S_NAMESPACE"
                '''
            }
        }
    }

    post {
        success {
            echo 'CI/CD successful! PHP image pushed to ECR and deployed to Kubernetes.'
        }

        failure {
            echo 'Pipeline failed. Check the Jenkins console output.'
        }
    }
}
